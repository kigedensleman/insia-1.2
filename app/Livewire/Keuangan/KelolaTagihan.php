<?php

namespace App\Livewire\Keuangan;

use Livewire\Component;
use App\Models\TagihanMahasiswa;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;

class KelolaTagihan extends Component
{
    use WithPagination;

    public $cari = '';
    public $kategori_filter = '';
    public $id_tagihan, $potongan, $keterangan_potongan, $info_mahasiswa;
    public ?int $id_hapus = null;
    public string $alasan_penghapusan = '';
    public $is_editing = false;

    public function editPotongan($id)
    {
        $this->batalHapusTagihan();
        // Load relasi mahasiswa agar bisa ambil nama
        $tagihan = TagihanMahasiswa::with(['mahasiswa', 'kategori'])->findOrFail($id);
        if ($this->tagihanTerkunci($tagihan)) {
            session()->flash('error', 'Potongan tidak dapat diubah karena tagihan masih memiliki pembayaran aktif atau pengajuan yang belum diproses.');
            return;
        }
        
        $this->id_tagihan = $tagihan->id;
        $this->potongan = $tagihan->potongan;
        $this->keterangan_potongan = $tagihan->keterangan_potongan;
        
        // Simpan identitas untuk ditampilkan di form
        $this->info_mahasiswa = $tagihan->mahasiswa->nama_lengkap . " (" . $tagihan->mahasiswa->nim . ")";
        
        $this->is_editing = true;
    }

    public function simpanPotongan()
    {
        $tagihanAwal = TagihanMahasiswa::with('kategori')->findOrFail($this->id_tagihan);
        if ($this->tagihanTerkunci($tagihanAwal)) {
            $this->batalEditPotongan();
            session()->flash('error', 'Potongan tidak dapat diubah karena tagihan masih memiliki pembayaran aktif atau pengajuan yang belum diproses.');
            return;
        }

        $maksPotongan = (float) ($tagihanAwal->total_nominal ?? $tagihanAwal->kategori?->nominal ?? 0);
        $this->validate([
            'potongan' => 'required|numeric|min:0|max:' . $maksPotongan,
            'keterangan_potongan' => 'required|string|min:5|max:255'
        ]);

        try {
            $update = DB::transaction(function () use ($maksPotongan) {
                $tagihan = TagihanMahasiswa::with('kategori')->whereKey($this->id_tagihan)->lockForUpdate()->firstOrFail();
                if ($this->tagihanTerkunci($tagihan)) {
                    throw new \RuntimeException('Potongan tidak dapat diubah karena tagihan masih memiliki pembayaran aktif atau pengajuan yang belum diproses.');
                }
                $nominalMaksimumSaatIni = (float) ($tagihan->total_nominal ?? $tagihan->kategori?->nominal ?? 0);
                if ((float) $this->potongan > min($maksPotongan, $nominalMaksimumSaatIni)) {
                    throw new \RuntimeException('Potongan tidak boleh melebihi nilai kewajiban tagihan.');
                }

                $tagihan->potongan = $this->potongan;
                $tagihan->keterangan_potongan = trim($this->keterangan_potongan);
                $tagihan->hitungSisa();
                return $tagihan->save();
            });
        } catch (\RuntimeException $exception) {
            session()->flash('error', $exception->getMessage());
            return;
        }

        if ($update) {
            session()->flash('pesan', 'Potongan untuk ' . $this->info_mahasiswa . ' berhasil diperbarui.');
        } else {
            session()->flash('error', 'Gagal memperbarui data di database.');
        }

        $this->batalEditPotongan();
    }

    public function batalEditPotongan(): void
    {
        $this->reset(['is_editing', 'id_tagihan', 'potongan', 'keterangan_potongan', 'info_mahasiswa']);
    }

    public function mulaiHapusTagihan(int $id): void
    {
        $this->batalEditPotongan();
        $tagihan = TagihanMahasiswa::with(['mahasiswa', 'pembayaran'])->findOrFail($id);
        if ($this->tagihanTerkunci($tagihan)) {
            session()->flash('error', 'Tagihan dengan pembayaran aktif atau pengajuan yang belum diproses tidak dapat diarsipkan.');
            return;
        }

        $this->id_hapus = $tagihan->id;
        $this->info_mahasiswa = $tagihan->mahasiswa?->nama_lengkap . ' (' . ($tagihan->mahasiswa?->nim ?: '-') . ')';
        $this->alasan_penghapusan = '';
    }

    public function batalHapusTagihan(): void
    {
        $this->id_hapus = null;
        $this->alasan_penghapusan = '';
        $this->resetErrorBag('alasan_penghapusan');
    }

    public function hapusTagihan(int $id): void
    {
        if ($this->id_hapus !== $id) {
            abort(403);
        }

        $this->validate([
            'alasan_penghapusan' => 'required|string|min:8|max:1000',
        ]);

        try {
            DB::transaction(function () use ($id) {
                $tagihan = TagihanMahasiswa::whereKey($id)->lockForUpdate()->firstOrFail();
                if ($this->tagihanTerkunci($tagihan)) {
                    throw new \RuntimeException('Tagihan dengan pembayaran aktif atau pengajuan yang belum diproses tidak dapat diarsipkan.');
                }

                $tagihan->alasan_penghapusan = trim($this->alasan_penghapusan);
                $tagihan->dihapus_oleh = auth()->id();
                $tagihan->save();
                $tagihan->delete();
            });
        } catch (\RuntimeException $exception) {
            session()->flash('error', $exception->getMessage());
            return;
        }

        $this->batalHapusTagihan();
        session()->flash('pesan', 'Tagihan diarsipkan. Alasan, operator, dan waktu penghapusan tersimpan untuk audit.');
    }

    public function hapusPermanenTagihan(int $id): void
    {
        abort_unless(auth()->user()?->peran === 'superadmin', 403);

        try {
            app(\App\Services\PerubahanBkuService::class)->hapusTagihanPermanen($id);
        } catch (\RuntimeException $exception) {
            session()->flash('error', $exception->getMessage());
            return;
        }

        if ($this->id_hapus === $id) {
            $this->batalHapusTagihan();
        }
        if ($this->id_tagihan === $id) {
            $this->batalEditPotongan();
        }
        session()->flash('pesan', 'Tagihan dan seluruh data pembayaran serta kas terkait berhasil dihapus permanen. Tagihan lain yang terdampak dihitung ulang.');
    }

    private function tagihanTerkunci(TagihanMahasiswa $tagihan): bool
    {
        return $tagihan->status !== 'belum_bayar'
            || (float) ($tagihan->total_dibayar ?? 0) > 0
            || $tagihan->bukti_pembayaran !== null
            || (float) ($tagihan->nominal_pengajuan ?? 0) > 0
            || $tagihan->pembayaran()->where('status', '!=', 'dibatalkan')->exists();
    }

    public function render()
    {
        $tagihan = TagihanMahasiswa::with([
            'mahasiswa',
            'kategori',
            'periode',
            'pembayaran' => fn ($query) => $query->where('status', '!=', 'dibatalkan'),
        ])
            ->whereHas('mahasiswa', function($q) {
                $q->where('nama_lengkap', 'like', '%'.$this->cari.'%')
                  ->orWhere('nim', 'like', '%'.$this->cari.'%');
            })
            ->when($this->kategori_filter !== '', function ($query) {
                $query->where('kategori_tagihan_id', (int) $this->kategori_filter);
            })
            ->latest()
            ->paginate(15);

        return view('livewire.keuangan.kelola-tagihan', [
            'daftar_tagihan' => $tagihan,
            'daftar_kategori' => \App\Models\KategoriTagihan::orderBy('nama_kategori')->get(),
        ])->layout('layouts.app');
    }

    public function updatedCari(): void
    {
        $this->resetPage();
    }

    public function updatedKategoriFilter(): void
    {
        $this->resetPage();
    }
}
