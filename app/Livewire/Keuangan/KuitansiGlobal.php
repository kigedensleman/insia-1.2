<?php

namespace App\Livewire\Keuangan;

use App\Models\PembayaranTagihan;
use Livewire\Component;
use Livewire\WithPagination;

class KuitansiGlobal extends Component
{
    use WithPagination;

    public string $cari = '';
    public string $tanggal_mulai = '';
    public string $tanggal_selesai = '';

    public function updated($property): void
    {
        if (in_array($property, ['cari', 'tanggal_mulai', 'tanggal_selesai'], true)) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $pembayaran = PembayaranTagihan::query()
            ->with(['tagihan.mahasiswa.prodi', 'tagihan.kategori'])
            ->where('status', 'tercatat')
            ->when(trim($this->cari) !== '', function ($query) {
                $search = trim($this->cari);
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->whereHas('tagihan.mahasiswa', fn ($mhs) => $mhs
                        ->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%")
                        ->orWhereHas('prodi', fn ($prodi) => $prodi->where('nama_prodi', 'like', "%{$search}%")))
                        ->orWhereHas('tagihan.kategori', fn ($kategori) => $kategori->where('nama_kategori', 'like', "%{$search}%"));
                    if (is_numeric($search)) {
                        $subQuery->orWhere('pembayaran_tagihan.id', (int) $search);
                    }
                });
            })
            ->when($this->tanggal_mulai, fn ($query) => $query->whereDate('tanggal_bayar', '>=', $this->tanggal_mulai))
            ->when($this->tanggal_selesai, fn ($query) => $query->whereDate('tanggal_bayar', '<=', $this->tanggal_selesai))
            ->latest('tanggal_bayar')
            ->latest('id')
            ->paginate(20);

        return view('livewire.keuangan.kuitansi-global', compact('pembayaran'))
            ->layout('layouts.kasir');
    }
}
