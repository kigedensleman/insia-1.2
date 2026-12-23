<?php

namespace App\Livewire\Keuangan;

use App\Models\Mahasiswa;
use App\Models\TagihanMahasiswa;
use Livewire\Component;

class LaporanPembayaranMahasiswa extends Component
{
    public string $cari = '';
    public ?int $mahasiswaId = null;

    public function pilihMahasiswa(int $id): void
    {
        Mahasiswa::findOrFail($id);
        $this->mahasiswaId = $id;
    }

    public function resetPilihan(): void
    {
        $this->mahasiswaId = null;
    }

    public function render()
    {
        $mahasiswaTerpilih = $this->mahasiswaId
            ? Mahasiswa::with('prodi')->findOrFail($this->mahasiswaId)
            : null;

        $hasilCari = collect();
        if (!$mahasiswaTerpilih && trim($this->cari) !== '') {
            $cari = trim($this->cari);
            $hasilCari = Mahasiswa::with('prodi')
                ->where(function ($query) use ($cari) {
                    $query->where('nama_lengkap', 'like', "%{$cari}%")
                        ->orWhere('nim', 'like', "%{$cari}%")
                        ->orWhereHas('prodi', fn ($prodi) => $prodi->where('nama_prodi', 'like', "%{$cari}%"));
                })
                ->orderBy('nama_lengkap')
                ->limit(30)
                ->get();
        }

        $tagihan = $mahasiswaTerpilih
            ? TagihanMahasiswa::with(['kategori', 'periode', 'pembayaran' => fn ($query) => $query
                ->where('status', '!=', 'dibatalkan')->orderBy('tanggal_bayar')->orderBy('id')])
                ->where('mahasiswa_id', $mahasiswaTerpilih->id_mhs)
                ->orderBy('created_at')
                ->orderBy('id')
                ->get()
            : collect();

        return view('livewire.keuangan.laporan-pembayaran-mahasiswa', compact(
            'mahasiswaTerpilih', 'hasilCari', 'tagihan'
        ))->layout('layouts.app');
    }
}
