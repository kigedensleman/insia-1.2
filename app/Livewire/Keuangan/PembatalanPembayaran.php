<?php

namespace App\Livewire\Keuangan;

use App\Models\PembayaranTagihan;
use App\Models\TagihanMahasiswa;
use App\Models\PermintaanPembatalanPembayaran as PermintaanPembatalan;
use Illuminate\Support\Facades\DB;
use App\Services\PembatalanPembayaranService;
use Livewire\Component;
use Livewire\WithPagination;

class PembatalanPembayaran extends Component
{
    use WithPagination;

    public string $status_filter = 'menunggu';
    public string $catatan_penolakan = '';
    public array $jenis_penyelesaian = [];
    public array $catatan_pemrosesan = [];
    public array $tanggal_pengembalian = [];
    public array $cari_target = [];
    public array $target_tagihan = [];

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function setujui(int $id): void
    {
        $this->pastikanSupervisor();

        try {
            $permintaan = PermintaanPembatalan::findOrFail($id);
            if ((int) $permintaan->diajukan_oleh === (int) auth()->id()) {
                throw new \RuntimeException('Pengaju tidak dapat menyetujui permintaannya sendiri.');
            }

            $jenis = $this->jenis_penyelesaian[$id] ?? '';
            if (!in_array($jenis, ['koreksi_alokasi', 'pengembalian', 'salah_catat'], true)) {
                throw new \RuntimeException('Pilih jenis penyelesaian sebelum menyetujui.');
            }

            $rules = ["catatan_pemrosesan.{$id}" => 'required|string|min:8|max:1000'];
            if ($jenis === 'pengembalian') {
                $rules["tanggal_pengembalian.{$id}"] = 'required|date';
            }
            $pembayaran = $permintaan->pembayaran()->get();
            if ($jenis === 'koreksi_alokasi') {
                foreach ($pembayaran as $item) {
                    $rules["target_tagihan.{$item->id}"] = 'required|integer|exists:tagihan_mahasiswa,id';
                }
            }
            $this->validate($rules);

            app(PembatalanPembayaranService::class)->setujui(
                $id,
                (int) auth()->id(),
                $jenis,
                $this->target_tagihan,
                $this->catatan_pemrosesan[$id],
                $this->tanggal_pengembalian[$id] ?? null
            );
        } catch (\RuntimeException $exception) {
            session()->flash('error', $exception->getMessage());
            return;
        }

        $pesan = match ($jenis) {
            'koreksi_alokasi' => 'Alokasi pembayaran dikoreksi tanpa membuat arus kas baru. Saldo tagihan asal dan tujuan dihitung ulang.',
            'pengembalian' => 'Pembatalan disetujui dan pengembalian kas dicatat sebagai pengeluaran.',
            default => 'Catatan salah/duplikat dibatalkan dan penerimaan yang tidak terjadi dikeluarkan dari perhitungan BKU.',
        };
        session()->flash('pesan', $pesan);
    }

    public function tolak(int $id): void
    {
        $this->pastikanSupervisor();
        $this->validate(['catatan_penolakan' => 'required|string|min:5|max:1000']);

        try {
            DB::transaction(function () use ($id) {
                $permintaan = PermintaanPembatalan::whereKey($id)->lockForUpdate()->firstOrFail();
                if ($permintaan->status !== 'menunggu') {
                    throw new \RuntimeException('Permintaan ini sudah pernah diproses.');
                }
                if ((int) $permintaan->diajukan_oleh === (int) auth()->id()) {
                    throw new \RuntimeException('Pengaju tidak dapat memutuskan permintaannya sendiri.');
                }

                PembayaranTagihan::where('transaction_group_id', $permintaan->transaction_group_id)
                    ->where('permintaan_pembatalan_id', $permintaan->id)
                    ->where('status', 'menunggu_pembatalan')
                    ->update(['status' => 'tercatat']);

                $permintaan->update([
                    'status' => 'ditolak',
                    'diputuskan_oleh' => auth()->id(),
                    'diputuskan_pada' => now(),
                    'catatan_penolakan' => trim($this->catatan_penolakan),
                ]);
            });
        } catch (\RuntimeException $exception) {
            session()->flash('error', $exception->getMessage());
            return;
        }

        $this->catatan_penolakan = '';
        session()->flash('pesan', 'Permintaan ditolak. Pembayaran tetap tercatat dan tidak ada perubahan pada saldo.');
    }

    private function pastikanSupervisor(): void
    {
        // Middleware route mengizinkan superadmin secara eksplisit sebagai bypass;
        // samakan pemeriksaan aksi Livewire agar persetujuan/tolak konsisten.
        abort_unless(in_array(auth()->user()?->peran, ['superadmin', 'admin', 'keuangan'], true), 403);
    }

    public function render()
    {
        $permintaan = PermintaanPembatalan::with([
            'pengaju',
            'pemutus',
            'pembayaran.tagihan.mahasiswa.prodi',
            'pembayaran.tagihan.kategori',
        ])
            ->when($this->status_filter !== 'semua', fn ($query) => $query->where('status', $this->status_filter))
            ->latest('id')
            ->paginate(15);

        $pilihanTarget = [];
        foreach ($permintaan as $item) {
            foreach ($item->pembayaran as $pembayaran) {
                $cari = trim($this->cari_target[$pembayaran->id] ?? '');
                $pilihan = TagihanMahasiswa::with(['mahasiswa.prodi', 'kategori'])
                    ->whereIn('status', ['belum_bayar', 'sebagian'])
                    ->whereNull('bukti_pembayaran')
                    ->where(function ($query) {
                        $query->whereNull('nominal_pengajuan')->orWhere('nominal_pengajuan', '<=', 0);
                    })
                    ->where('id', '!=', $pembayaran->tagihan_mahasiswa_id)
                    ->when($cari !== '', function ($query) use ($cari) {
                        $query->where(function ($sub) use ($cari) {
                            $sub->whereHas('mahasiswa', fn ($mhs) => $mhs
                                ->where('nama_lengkap', 'like', "%{$cari}%")
                                ->orWhere('nim', 'like', "%{$cari}%")
                                ->orWhereHas('prodi', fn ($prodi) => $prodi->where('nama_prodi', 'like', "%{$cari}%")))
                                ->orWhereHas('kategori', fn ($kategori) => $kategori->where('nama_kategori', 'like', "%{$cari}%"));
                            if (is_numeric($cari)) {
                                $sub->orWhere('tagihan_mahasiswa.id', (int) $cari);
                            }
                        });
                    }, fn ($query) => $query->where('mahasiswa_id', $pembayaran->tagihan?->mahasiswa_id))
                    ->latest('id')
                    ->limit(30)
                    ->get();

                $selected = $this->target_tagihan[$pembayaran->id] ?? null;
                if ($selected && !$pilihan->contains('id', (int) $selected)) {
                    $tagihanTerpilih = TagihanMahasiswa::with(['mahasiswa.prodi', 'kategori'])
                        ->whereIn('status', ['belum_bayar', 'sebagian'])
                        ->whereNull('bukti_pembayaran')
                        ->where(function ($query) {
                            $query->whereNull('nominal_pengajuan')->orWhere('nominal_pengajuan', '<=', 0);
                        })
                        ->find($selected);
                    if ($tagihanTerpilih) {
                        $pilihan->prepend($tagihanTerpilih);
                    }
                }
                $pilihanTarget[$pembayaran->id] = $pilihan;
            }
        }

        return view('livewire.keuangan.pembatalan-pembayaran', compact('permintaan', 'pilihanTarget'))
            ->layout('layouts.app');
    }
}
