<?php

namespace App\Livewire\Keuangan;

use Livewire\Component;
use App\Models\TagihanMahasiswa;
use App\Models\PeriodeAkademik;
use App\Models\ProgramStudi;
use App\Models\Mahasiswa;
use App\Models\KategoriTagihan;
use Livewire\WithPagination;

class Laporan extends Component
{
    use WithPagination;

    public $periode_id;
    public $periode_aktif_id;
    public $kelompok_periode = 'berjalan';
    public $angkatan_filter = 'semua';
    public $prodi_filter = 'semua';
    public $status_filter = 'lunas';
    public $cari_nama = '';
    public $tanggal_mulai = '';
    public $tanggal_selesai = '';
    public $kategori_filter = 'semua';

    public function mount()
    {
        $periodeAktif = PeriodeAkademik::where('status', true)->first();
        $this->periode_aktif_id = $periodeAktif?->id;
        $this->periode_id = $periodeAktif?->id;
    }

    public function updatedPeriodeId() { $this->resetPage(); }
    public function updatedKelompokPeriode() { $this->resetPage(); }
    public function updatedAngkatanFilter() { $this->resetPage(); }
    public function updatedKategoriFilter() { $this->resetPage(); }
    public function updatedProdiFilter() { $this->resetPage(); }
    public function updatedStatusFilter() { $this->resetPage(); }
    public function updatedCariNama() { $this->resetPage(); }
    public function updatedTanggalMulai() { $this->resetPage(); }
    public function updatedTanggalSelesai() { $this->resetPage(); }

    public function hapusFilterTanggal(): void
    {
        $this->tanggal_mulai = '';
        $this->tanggal_selesai = '';
        $this->resetPage();
    }

    private function pembayaranDalamRentang($query)
    {
        return $query
            ->when($this->tanggal_mulai, fn($q) => $q->whereDate('tanggal_bayar', '>=', $this->tanggal_mulai))
            ->when($this->tanggal_selesai, fn($q) => $q->whereDate('tanggal_bayar', '<=', $this->tanggal_selesai));
    }

    private function filterPeriode($query)
    {
        return match ($this->kelompok_periode) {
            'berjalan' => $query->where(function ($q) {
                $q->where('periode_akademik_id', $this->periode_aktif_id)
                    ->orWhereNull('periode_akademik_id');
            }),
            'terdahulu' => $query->whereNotNull('periode_akademik_id')
                ->when($this->periode_aktif_id, fn($q) => $q->where('periode_akademik_id', '!=', $this->periode_aktif_id)),
            'tertentu' => $query->where('periode_akademik_id', $this->periode_id ?: 0),
            default => $query,
        };
    }

    private function filterAngkatan($query)
    {
        return $query->when($this->angkatan_filter !== 'semua', function ($q) {
            $q->whereHas('mahasiswa', fn($mahasiswa) =>
                $mahasiswa->where('angkatan', $this->angkatan_filter)
            );
        });
    }

    private function filterProdi($query)
    {
        return $query->when($this->prodi_filter !== 'semua', fn ($q) =>
            $q->whereHas('mahasiswa', fn ($mahasiswa) =>
                $mahasiswa->where('program_studi_id', $this->prodi_filter)
            )
        );
    }

    private function filterKategori($query)
    {
        return $query->when($this->kategori_filter !== 'semua', fn ($q) =>
            $q->where('kategori_tagihan_id', $this->kategori_filter)
        );
    }

  public function render()
{
    // 1. Ambil data tagihan beserta kategorinya
    $queryRingkasan = $this->filterKategori($this->filterProdi($this->filterAngkatan($this->filterPeriode(
        TagihanMahasiswa::with([
            'kategori', 'mahasiswa', 'periode',
            'pembayaran' => fn($q) => $this->pembayaranDalamRentang($q)->where('status', '!=', 'dibatalkan'),
        ])
    ))))->get();

    // 2. Hitung Ringkasan dengan rumus: (Nominal - Potongan)
    $total_target = $queryRingkasan->sum(function($t) {
        return $t->total_harus_bayar;
    });

    $total_lunas = $queryRingkasan->sum(function($t) {
        return (float) $t->pembayaran->sum('nominal');
    });

    $total_tunggakan = $total_target - $queryRingkasan->sum(fn($t) => (float) ($t->total_dibayar ?? 0));

    // 3. Data untuk Tabel Detail
    $data_tabel = $this->filterKategori($this->filterProdi($this->filterAngkatan($this->filterPeriode(
        TagihanMahasiswa::with([
            'mahasiswa', 'kategori', 'periode',
            'pembayaran' => fn($q) => $this->pembayaranDalamRentang($q)->where('status', '!=', 'dibatalkan'),
        ])
    ))))
        ->when($this->status_filter == 'lunas', fn($q) => $q->where('status', 'lunas'))
        ->when($this->status_filter === 'perorangan_lunas', fn($q) => $q->where('status', 'lunas')->where('sumber_tagihan', 'perorangan'))
        ->when(in_array($this->status_filter, ['lunas', 'perorangan_lunas'], true) && ($this->tanggal_mulai || $this->tanggal_selesai), fn($q) =>
            $q->whereHas('pembayaran', fn($p) => $this->pembayaranDalamRentang($p))
        )
        ->when($this->status_filter == 'tunggakan', fn($q) => $q->whereIn('status', ['belum_bayar', 'sebagian']))
        ->whereHas('mahasiswa', fn($q) => $q->where('nama_lengkap', 'like', '%'.$this->cari_nama.'%'))
        ->paginate(15);

    return view('livewire.keuangan.laporan', [
        'daftar_periode' => PeriodeAkademik::latest()->get(),
        'daftar_angkatan' => Mahasiswa::whereNotNull('angkatan')->distinct()->orderBy('angkatan')->pluck('angkatan'),
        'daftar_prodi' => ProgramStudi::orderBy('nama_prodi')->get(),
        'periode_aktif' => $this->periode_aktif_id ? PeriodeAkademik::find($this->periode_aktif_id) : null,
        'total_target' => $total_target,
        'total_lunas' => $total_lunas,
        'total_tunggakan' => $total_tunggakan,
        'data_tabel' => $data_tabel,
        'daftar_kategori' => KategoriTagihan::orderBy('nama_kategori')->get(['id', 'nama_kategori', 'jenis_tagihan']),
    ])->layout('layouts.app');
}
}
