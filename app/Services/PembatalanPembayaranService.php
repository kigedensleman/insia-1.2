<?php

namespace App\Services;

use App\Models\KategoriKas;
use App\Models\KasUmum;
use App\Models\PembayaranTagihan;
use App\Models\PermintaanPembatalanPembayaran;
use App\Models\TagihanMahasiswa;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PembatalanPembayaranService
{
    public function ajukan(int $pembayaranId, int $pengajuId, string $alasan): void
    {
        DB::transaction(function () use ($pembayaranId, $pengajuId, $alasan) {
            $this->buatPermintaan($pembayaranId, $pengajuId, $alasan, 'persetujuan');
        });
    }

    public function batalkanLangsungOlehAdmin(int $pembayaranId, int $adminId, string $alasan): void
    {
        DB::transaction(function () use ($pembayaranId, $adminId, $alasan) {
            $permintaan = $this->buatPermintaan($pembayaranId, $adminId, $alasan, 'admin_langsung');
            $this->setujui(
                $permintaan->id,
                $adminId,
                'pengembalian',
                [],
                'Pengembalian uang dicatat oleh admin saat pembatalan langsung.',
                now()->toDateString()
            );
        });
    }

    private function buatPermintaan(int $pembayaranId, int $pengajuId, string $alasan, string $caraPemrosesan): PermintaanPembatalanPembayaran
    {
        $pembayaran = PembayaranTagihan::whereKey($pembayaranId)->lockForUpdate()->firstOrFail();
        if ($pembayaran->status !== 'tercatat') {
            throw new \RuntimeException('Transaksi ini tidak tersedia untuk diajukan pembatalan.');
        }

        $transactionGroupId = $pembayaran->transaction_group_id ?: (string) Str::uuid();
        if (!$pembayaran->transaction_group_id) {
            $pembayaran->transaction_group_id = $transactionGroupId;
            $pembayaran->save();
        }

        $pembayaranDalamTransaksi = PembayaranTagihan::where('transaction_group_id', $transactionGroupId)
            ->lockForUpdate()
            ->get();
        if ($pembayaranDalamTransaksi->isEmpty() || $pembayaranDalamTransaksi->contains(fn ($item) => $item->status !== 'tercatat')) {
            throw new \RuntimeException('Sebagian transaksi sudah diproses. Muat ulang halaman lalu periksa statusnya.');
        }

        $permintaan = PermintaanPembatalanPembayaran::create([
            'transaction_group_id' => $transactionGroupId,
            'alasan' => trim($alasan),
            'diajukan_oleh' => $pengajuId,
            'diajukan_pada' => now(),
            'status' => 'menunggu',
            'cara_pemrosesan' => $caraPemrosesan,
        ]);

        PembayaranTagihan::where('transaction_group_id', $transactionGroupId)->update([
            'status' => 'menunggu_pembatalan',
            'permintaan_pembatalan_id' => $permintaan->id,
        ]);

        return $permintaan;
    }

    public function setujui(
        int $permintaanId,
        int $pemutusId,
        string $jenisPenyelesaian = 'pengembalian',
        array $targetTagihan = [],
        ?string $catatanPemrosesan = null,
        ?string $tanggalPengembalian = null
    ): void
    {
        if (!in_array($jenisPenyelesaian, ['koreksi_alokasi', 'pengembalian', 'salah_catat'], true)) {
            throw new \RuntimeException('Jenis penyelesaian pembatalan tidak valid.');
        }

        DB::transaction(function () use ($permintaanId, $pemutusId, $jenisPenyelesaian, $targetTagihan, $catatanPemrosesan, $tanggalPengembalian) {
            $permintaan = PermintaanPembatalanPembayaran::whereKey($permintaanId)->lockForUpdate()->firstOrFail();
            if ($permintaan->status !== 'menunggu') {
                throw new \RuntimeException('Permintaan ini sudah pernah diproses.');
            }

            $pembayaran = PembayaranTagihan::where('transaction_group_id', $permintaan->transaction_group_id)
                ->with(['tagihan.mahasiswa', 'tagihan.kategori'])
                ->lockForUpdate()
                ->get();

            if ($pembayaran->isEmpty() || $pembayaran->contains(fn ($item) =>
                $item->status !== 'menunggu_pembatalan' || (int) $item->permintaan_pembatalan_id !== $permintaan->id
            )) {
                throw new \RuntimeException('Status pembayaran tidak sesuai dengan permintaan pembatalan.');
            }

            $tagihanTerdampak = collect();

            if ($jenisPenyelesaian === 'koreksi_alokasi') {
                $targetTerpakai = [];
                $tagihanDalamTransaksi = $pembayaran->pluck('tagihan_mahasiswa_id')->map(fn ($id) => (int) $id)->all();
                foreach ($pembayaran as $item) {
                    $targetId = (int) ($targetTagihan[$item->id] ?? 0);
                    if ($targetId <= 0) {
                        throw new \RuntimeException('Pilih tagihan tujuan untuk setiap pembayaran yang dialihkan.');
                    }

                    $tagihanAsal = TagihanMahasiswa::withTrashed()->whereKey($item->tagihan_mahasiswa_id)->lockForUpdate()->firstOrFail();
                    $tujuan = TagihanMahasiswa::with(['kategori', 'mahasiswa'])
                        ->whereKey($targetId)
                        ->whereIn('status', ['belum_bayar', 'sebagian'])
                        ->lockForUpdate()
                        ->firstOrFail();
                    if ($tujuan->trashed()
                        || in_array((int) $tujuan->id, $tagihanDalamTransaksi, true)
                        || $tujuan->bukti_pembayaran !== null
                        || (float) ($tujuan->nominal_pengajuan ?? 0) > 0) {
                        throw new \RuntimeException('Tagihan tujuan tidak valid atau sama dengan tagihan asal.');
                    }

                    $sisaTujuan = (float) ($tujuan->sisa_nominal ?? $tujuan->total_harus_bayar);
                    $sisaSetelahPilihanSebelumnya = $sisaTujuan - (float) ($targetTerpakai[$tujuan->id] ?? 0);
                    if ((float) $item->nominal > $sisaSetelahPilihanSebelumnya) {
                        throw new \RuntimeException('Nominal pembayaran melebihi sisa tagihan tujuan untuk pembayaran #' . $item->id . '.');
                    }
                    $targetTerpakai[$tujuan->id] = (float) ($targetTerpakai[$tujuan->id] ?? 0) + (float) $item->nominal;

                    $tagihanTerdampak->push($tagihanAsal->id, $tujuan->id);
                    $item->tagihan_mahasiswa_id = $tujuan->id;
                    $item->status = 'tercatat';
                    $item->save();

                    if ($item->kas_umum_id) {
                        KasUmum::whereKey($item->kas_umum_id)->update([
                            'tagihan_mahasiswa_id' => $tujuan->id,
                            'permintaan_pembatalan_id' => $permintaan->id,
                        ]);
                    }
                }
            } else {
                foreach ($pembayaran as $item) {
                    $item->status = 'dibatalkan';
                    $item->save();
                    $tagihanTerdampak->push($item->tagihan_mahasiswa_id);

                    $kasAsal = $item->kas_umum_id ? KasUmum::whereKey($item->kas_umum_id)->lockForUpdate()->first() : null;
                    if ($kasAsal) {
                        $kasAsal->permintaan_pembatalan_id = $permintaan->id;
                        if ($jenisPenyelesaian === 'salah_catat') {
                            // Pertahankan jejak audit, tetapi keluarkan penerimaan yang tidak pernah terjadi dari saldo BKU.
                            $kasAsal->status = 'dikoreksi';
                            $kasAsal->save();
                        }
                    }

                    if ($jenisPenyelesaian === 'pengembalian') {
                        $kategoriKas = KategoriKas::firstOrCreate(
                            ['nama_kategori' => 'Pengembalian Pembayaran Mahasiswa'],
                            ['jenis' => 'keluar']
                        );
                        if ($kategoriKas->jenis !== 'keluar') {
                            throw new \RuntimeException('Kategori kas pengembalian harus bertipe pengeluaran. Periksa pengaturan kategori kas.');
                        }

                        $rekeningKas = \App\Models\RekeningKas::pastikanUntukUser(auth()->user());

                        KasUmum::create([
                            'tanggal' => $tanggalPengembalian ?: now()->toDateString(),
                            'jenis' => 'keluar',
                            'keterangan' => Str::limit("Pengembalian pembayaran #{$item->id} (permintaan #{$permintaan->id}) - {$permintaan->alasan}", 255, '...'),
                            'nominal' => $item->nominal,
                            'kategori' => 'Pengembalian Pembayaran Mahasiswa',
                            'kategori_kas_id' => $kategoriKas->id,
                            'tagihan_mahasiswa_id' => $item->tagihan_mahasiswa_id,
                            'permintaan_pembatalan_id' => $permintaan->id,
                            'rekening_kas_id' => $rekeningKas?->id,
                            'dicatat_oleh' => auth()->id(),
                        ]);
                    }
                }
            }

            foreach ($tagihanTerdampak->unique() as $tagihanId) {
                $tagihan = TagihanMahasiswa::withTrashed()->whereKey($tagihanId)->lockForUpdate()->firstOrFail();
                $tagihan->total_dibayar = $tagihan->pembayaran()
                    ->where('status', '!=', 'dibatalkan')
                    ->sum('nominal');
                $tagihan->hitungSisa();
                $tagihan->save();
            }

            $permintaan->update([
                'status' => 'disetujui',
                'diputuskan_oleh' => $pemutusId,
                'diputuskan_pada' => now(),
                'catatan_penolakan' => null,
                'jenis_penyelesaian' => $jenisPenyelesaian,
                'catatan_pemrosesan' => trim((string) $catatanPemrosesan),
                'tanggal_pengembalian' => $jenisPenyelesaian === 'pengembalian' ? ($tanggalPengembalian ?: now()->toDateString()) : null,
            ]);
        });
    }
}
