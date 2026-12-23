<?php

namespace App\Services;

use App\Models\KasUmum;
use App\Models\PembayaranTagihan;
use App\Models\PermintaanPembatalanPembayaran;
use App\Models\TagihanMahasiswa;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PerubahanBkuService
{
    public function hapusTagihanPermanen(int $tagihanId): void
    {
        $berkasDihapus = DB::transaction(function () use ($tagihanId) {
            $tagihan = TagihanMahasiswa::withTrashed()->whereKey($tagihanId)->lockForUpdate()->firstOrFail();
            if ($tagihan->status === 'lunas'
                || ((float) ($tagihan->total_dibayar ?? 0) > 0 && (float) ($tagihan->sisa_nominal ?? 0) <= 0)) {
                throw new \RuntimeException('Tagihan yang sudah lunas/terbayar tidak dapat dihapus permanen.');
            }

            $pembayaranAwal = PembayaranTagihan::where('tagihan_mahasiswa_id', $tagihan->id)
                ->lockForUpdate()
                ->get();

            $kasLangsung = KasUmum::where('tagihan_mahasiswa_id', $tagihan->id)->lockForUpdate()->get();
            $permintaanIds = $pembayaranAwal->pluck('permintaan_pembatalan_id')
                ->merge($kasLangsung->pluck('permintaan_pembatalan_id'))
                ->filter()->unique();
            $groupIds = $pembayaranAwal->pluck('transaction_group_id')->filter()->unique();
            if ($permintaanIds->isNotEmpty()) {
                $groupIds = $groupIds->merge(
                    PermintaanPembatalanPembayaran::whereIn('id', $permintaanIds)->pluck('transaction_group_id')
                )->filter()->unique();
            }

            // Satu pembayaran kasir dapat dialokasikan ke beberapa tagihan. Hapus
            // satu rangkaian transaksi penuh supaya catatan kas dan pembayaran seimbang.
            $pembayaran = PembayaranTagihan::where(function ($query) use ($tagihan, $groupIds, $permintaanIds) {
                $query->where('tagihan_mahasiswa_id', $tagihan->id);
                if ($groupIds->isNotEmpty()) {
                    $query->orWhereIn('transaction_group_id', $groupIds);
                }
                if ($permintaanIds->isNotEmpty()) {
                    $query->orWhereIn('permintaan_pembatalan_id', $permintaanIds);
                }
            })->lockForUpdate()->get();

            $permintaanIds = $permintaanIds->merge($pembayaran->pluck('permintaan_pembatalan_id'))->filter()->unique();
            $groupIds = $groupIds->merge($pembayaran->pluck('transaction_group_id'))->filter()->unique();
            $pembayaranIds = $pembayaran->pluck('id');
            $tagihanTerdampak = $pembayaran->pluck('tagihan_mahasiswa_id')->filter()->unique();
            $tagihanTerdampak->push($tagihan->id);

            $kasIds = KasUmum::where('tagihan_mahasiswa_id', $tagihan->id)
                ->orWhereIn('id', $pembayaran->pluck('kas_umum_id')->filter())
                ->when($permintaanIds->isNotEmpty(), fn ($query) => $query->orWhereIn('permintaan_pembatalan_id', $permintaanIds))
                ->lockForUpdate()
                ->get(['id', 'tagihan_mahasiswa_id', 'permintaan_pembatalan_id']);

            $berkas = collect([$tagihan->bukti_pembayaran])
                ->merge($pembayaran->pluck('bukti_pembayaran'))
                ->filter()
                ->unique()
                ->values()
                ->all();

            PembayaranTagihan::whereIn('id', $pembayaranIds)->delete();
            KasUmum::whereIn('id', $kasIds->pluck('id'))->delete();
            PermintaanPembatalanPembayaran::whereIn('id', $permintaanIds)->delete();

            foreach ($tagihanTerdampak->reject(fn ($id) => (int) $id === (int) $tagihan->id) as $idTerdampak) {
                $tagihanLain = TagihanMahasiswa::withTrashed()->whereKey($idTerdampak)->lockForUpdate()->first();
                if ($tagihanLain) {
                    $this->hitungTagihan($tagihanLain);
                }
            }

            $tagihan->forceDelete();
            return $berkas;
        });

        DB::afterCommit(function () use ($berkasDihapus) {
            foreach ($berkasDihapus as $berkas) {
                Storage::disk('public')->delete($berkas);
            }
        });
    }

    public function editKas(int $kasId, array $data, int $operatorId): void
    {
        DB::transaction(function () use ($kasId, $data, $operatorId) {
            $kas = KasUmum::whereKey($kasId)->lockForUpdate()->firstOrFail();

            $pembayaran = PembayaranTagihan::where('kas_umum_id', $kas->id)
                ->lockForUpdate()
                ->first();
            if ($pembayaran && ($pembayaran->status !== 'tercatat' || $data['jenis'] !== 'masuk')) {
                throw new \RuntimeException('Transaksi pembayaran mahasiswa yang sudah diproses hanya dapat diedit sebagai pemasukan aktif.');
            }

            $kas->update([
                'tanggal' => $data['tanggal'],
                'keterangan' => $data['keterangan'],
                'jenis' => $data['jenis'],
                'nominal' => $data['nominal'],
                'kategori_kas_id' => $data['kategori_kas_id'],
                'kategori' => $data['kategori'],
                'dicatat_oleh' => $kas->dicatat_oleh ?: $operatorId,
                'diedit_pada' => now(),
            ]);

            if (!$kas->tagihan_mahasiswa_id) {
                return;
            }

            if (!$pembayaran) {
                return;
            }

            $tagihan = TagihanMahasiswa::whereKey($pembayaran->tagihan_mahasiswa_id)->lockForUpdate()->firstOrFail();
            $nominalLain = (float) PembayaranTagihan::where('tagihan_mahasiswa_id', $tagihan->id)
                ->where('id', '!=', $pembayaran->id)
                ->where('status', '!=', 'dibatalkan')
                ->sum('nominal');

            $nominalBaru = (float) $data['nominal'];
            if ($nominalBaru > max(0, (float) $tagihan->total_harus_bayar - $nominalLain)) {
                throw new \RuntimeException('Nominal edit melebihi sisa kewajiban yang tersedia pada tagihan terkait.');
            }

            $pembayaran->update([
                'nominal' => $nominalBaru,
                'tanggal_bayar' => $data['tanggal'],
                'keterangan' => $data['keterangan'],
            ]);

            $this->hitungTagihan($tagihan);
        });
    }

    public function hapusKas(int $kasId, int $operatorId): void
    {
        DB::transaction(function () use ($kasId, $operatorId) {
            $kas = KasUmum::whereKey($kasId)->lockForUpdate()->firstOrFail();

            $pembayaranAwal = PembayaranTagihan::where('kas_umum_id', $kas->id)
                ->lockForUpdate()
                ->get();

            $tagihanIds = $pembayaranAwal->pluck('tagihan_mahasiswa_id')->filter()->unique()->values();
            $pembayaranIds = collect($pembayaranAwal->pluck('id'));
            $permintaanIds = collect([$kas->permintaan_pembatalan_id])
                ->merge($pembayaranAwal->pluck('permintaan_pembatalan_id'))
                ->filter()
                ->unique()
                ->values();

            // Pengembalian dan pembayaran asal merupakan satu rangkaian pembatalan.
            // Menghapus salah satu baris BKU harus menghapus seluruh rangkaian agar
            // tidak tertinggal pengeluaran tanpa penerimaan atau status pembatalan yatim.
            if ($permintaanIds->isNotEmpty()) {
                $permintaan = PermintaanPembatalanPembayaran::whereIn('id', $permintaanIds)
                    ->lockForUpdate()
                    ->get();
                $groupIds = $permintaan->pluck('transaction_group_id')->filter()->unique();
                $anggotaPermintaan = PembayaranTagihan::where(function ($query) use ($permintaanIds, $groupIds) {
                    $query->whereIn('permintaan_pembatalan_id', $permintaanIds);
                    if ($groupIds->isNotEmpty()) {
                        $query->orWhereIn('transaction_group_id', $groupIds);
                    }
                })->lockForUpdate()->get();

                $pembayaranIds = $pembayaranIds->merge($anggotaPermintaan->pluck('id'))->unique();
                $tagihanIds = $tagihanIds->merge($anggotaPermintaan->pluck('tagihan_mahasiswa_id'))->filter()->unique();
            }

            foreach ($pembayaranAwal as $pembayaran) {
                if ($pembayaran->transaction_group_id) {
                    $anggotaGroup = PembayaranTagihan::where('transaction_group_id', $pembayaran->transaction_group_id)
                        ->lockForUpdate()
                        ->get();
                    $pembayaranIds = $pembayaranIds->merge($anggotaGroup->pluck('id'))->unique();
                    $tagihanIds = $tagihanIds->merge($anggotaGroup->pluck('tagihan_mahasiswa_id'))->filter()->unique();
                }
            }

            $kasIds = collect([$kas->id]);
            if ($pembayaranIds->isNotEmpty()) {
                $kasIds = $kasIds
                    ->merge(PembayaranTagihan::whereIn('id', $pembayaranIds)->pluck('kas_umum_id')->filter())
                    ->unique();

            }

            if ($permintaanIds->isNotEmpty()) {
                $kasIds = $kasIds->merge(
                    KasUmum::whereIn('permintaan_pembatalan_id', $permintaanIds)->pluck('id')
                )->unique();
            }

            PembayaranTagihan::whereIn('id', $pembayaranIds)->delete();
            KasUmum::whereIn('id', $kasIds)->delete();
            PermintaanPembatalanPembayaran::whereIn('id', $permintaanIds)->delete();

            foreach ($tagihanIds as $tagihanId) {
                $tagihan = TagihanMahasiswa::withTrashed()->whereKey($tagihanId)->lockForUpdate()->first();
                if ($tagihan) {
                    $this->hitungTagihan($tagihan);
                }
            }
        });
    }

    private function hitungTagihan(TagihanMahasiswa $tagihan): void
    {
        $totalDibayar = (float) PembayaranTagihan::where('tagihan_mahasiswa_id', $tagihan->id)
            ->where('status', '!=', 'dibatalkan')
            ->sum('nominal');

        $tagihan->total_dibayar = $totalDibayar;
        $tagihan->hitungSisa();
        $tagihan->save();
    }
}
