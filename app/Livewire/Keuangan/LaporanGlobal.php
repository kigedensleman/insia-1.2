<?php

namespace App\Livewire\Keuangan;

use App\Models\Mahasiswa;
use App\Models\PeriodeAkademik;
use App\Models\ProgramStudi;
use App\Services\LaporanGlobalService;
use Livewire\Component;

class LaporanGlobal extends Component
{
    public $jenis_laporan = 'semua';
    public $periode_id = 'semua', $angkatan = 'semua', $program_studi_id = 'semua';
    public $status_tagihan = 'semua', $sumber_kas = 'semua', $jenis_kas = 'semua';
    public $tanggal_mulai, $tanggal_selesai, $cari = '';

    public function updated($property): void
    {
        if (in_array($property, ['jenis_laporan', 'periode_id', 'angkatan', 'program_studi_id', 'status_tagihan', 'sumber_kas', 'jenis_kas', 'tanggal_mulai', 'tanggal_selesai', 'cari'], true)) {
            $this->resetPageIfNeeded();
        }
    }

    private function resetPageIfNeeded(): void
    {
        // Placeholder agar perubahan filter tetap diproses seragam oleh Livewire.
    }

    private function filters(): array
    {
        return [
            'periode_id' => $this->periode_id,
            'angkatan' => $this->angkatan,
            'program_studi_id' => $this->program_studi_id,
            'status_tagihan' => $this->status_tagihan,
            'sumber_kas' => $this->sumber_kas,
            'jenis_kas' => $this->jenis_kas,
            'tanggal_mulai' => $this->tanggal_mulai,
            'tanggal_selesai' => $this->tanggal_selesai,
            'cari' => $this->cari,
        ];
    }

    public function render(LaporanGlobalService $service)
    {
        $filters = $this->filters();

        return view('livewire.keuangan.laporan-global', [
            'ringkasan' => $service->summary($filters),
            'tagihan' => $this->jenis_laporan === 'semua' || $this->jenis_laporan === 'tagihan'
                ? $service->tagihan($filters)->latest('id')->limit(100)->get() : collect(),
            'pembayaran' => $this->jenis_laporan === 'semua' || $this->jenis_laporan === 'pembayaran'
                ? $service->pembayaran($filters)->latest('tanggal_bayar')->limit(100)->get() : collect(),
            'kas' => $this->jenis_laporan === 'semua' || $this->jenis_laporan === 'kas'
                ? $service->kas($filters)->latest('tanggal')->latest('id')->limit(100)->get() : collect(),
            'daftar_periode' => PeriodeAkademik::latest()->get(),
            'daftar_angkatan' => Mahasiswa::whereNotNull('angkatan')->distinct()->orderBy('angkatan')->pluck('angkatan'),
            'daftar_prodi' => ProgramStudi::orderBy('nama_prodi')->get(),
        ])->layout('layouts.app');
    }
}
