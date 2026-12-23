<?php

namespace App\Livewire\Keuangan;

use Livewire\Component;
use App\Models\Mahasiswa;
use App\Models\KategoriTagihan;
use App\Models\TagihanMahasiswa;
use Livewire\WithPagination;

class Tagihan extends Component
{
    use WithPagination;

    public $kategori_id, $angkatan_target, $jumlah_semester = 8;

public function generateTagihan()
{
    $this->validate([
        'kategori_id' => 'required',
        'angkatan_target' => 'required',
    ]);

    $kategori = KategoriTagihan::with('angkatans')->findOrFail($this->kategori_id);
    if ($kategori->jenis_tagihan === 'per_semester' && !(int) $kategori->jumlah_semester) {
        session()->flash('error', 'Kategori per semester belum memiliki Default Jml. Semester.');
        return;
    }
    if ($kategori->jenis_tagihan === 'per_tahun' && !(int) $kategori->jumlah_tahun) {
        session()->flash('error', 'Kategori per tahun belum memiliki Jumlah Tahun.');
        return;
    }

    $jumlahSatuan = match ($kategori->jenis_tagihan) {
        'per_semester' => (int) $kategori->jumlah_semester,
        'per_tahun' => (int) $kategori->jumlah_tahun,
        default => 1,
    };
    $jumlahSemester = $kategori->jenis_tagihan === 'per_tahun' ? $jumlahSatuan * 2 : $jumlahSatuan;
    $totalNominal = (float) $kategori->nominal * $jumlahSatuan;

    // Gabungkan data lama (kolom angkatan) dan data baru (relasi multi-angkatan).
    $cakupanAngkatan = $kategori->angkatans
        ->pluck('angkatan')
        ->map(fn ($v) => (int) $v)
        ->unique()
        ->values()
        ->all();

    if (!$cakupanAngkatan && $kategori->angkatan !== null) {
        $cakupanAngkatan = [(int) $kategori->angkatan];
    }

    // Jika memilih satu angkatan, pastikan angkatan itu benar-benar dicakup kategori.
    if ($this->angkatan_target !== 'semua') {
        $angkatanDipilih = (int) $this->angkatan_target;
        if ($cakupanAngkatan && !in_array($angkatanDipilih, $cakupanAngkatan, true)) {
            session()->flash('error', 'Angkatan yang dipilih tidak termasuk dalam cakupan kategori biaya tersebut.');
            return;
        }
    }

    $daftarMahasiswa = Mahasiswa::where('status', 'aktif')
        ->when($this->angkatan_target !== 'semua', fn ($q) => $q->where('angkatan', (int) $this->angkatan_target));

    // Pilihan "Semua Angkatan" hanya boleh memproses angkatan yang dicakup kategori.
    if ($this->angkatan_target === 'semua' && $cakupanAngkatan) {
        $daftarMahasiswa = $daftarMahasiswa->whereIn('angkatan', $cakupanAngkatan);
    }

    $daftarMahasiswa = $daftarMahasiswa->get();

    $berhasil = 0;
    $lewat = 0;

    foreach ($daftarMahasiswa as $mhs) {
        $tagihanKe = $kategori->jenis_tagihan === 'fleksibel'
            ? ((int) TagihanMahasiswa::where('mahasiswa_id', $mhs->id_mhs)
                ->where('kategori_tagihan_id', $this->kategori_id)->max('tagihan_ke') + 1)
            : null;

        // Biaya sekali/per semester hanya boleh dibuat satu kewajiban global.
        $ada = TagihanMahasiswa::where('mahasiswa_id', $mhs->id_mhs)
                ->where('kategori_tagihan_id', $this->kategori_id)
                ->exists();

        if (!$ada || $kategori->jenis_tagihan === 'fleksibel') {
            TagihanMahasiswa::create([
                'mahasiswa_id' => $mhs->id_mhs,
                'kategori_tagihan_id' => $this->kategori_id,
                'periode_akademik_id' => null,
                'total_nominal' => $totalNominal,
                'total_dibayar' => 0,
                'sisa_nominal' => $totalNominal,
                'jumlah_semester' => $jumlahSemester,
                'semester_mulai' => 1,
                'semester_selesai' => $jumlahSemester,
                'tagihan_ke' => $tagihanKe,
                'sumber_tagihan' => 'massal',
                'status' => 'belum_bayar',
                'tanggal_tagihan' => now(),
            ]);
            $berhasil++;
        } else {
            $lewat++;
        }
    }

    session()->flash('pesan', "Berhasil: $berhasil kewajiban global dibuat dengan total Rp " . number_format($totalNominal) . ". $lewat data dilewati.");
}

public function updatedAngkatanTarget()
{
    $this->kategori_id = null;
}

  public function render()
{
    // Jika satu angkatan dipilih, tampilkan kategori yang berlaku untuk semua
    // atau memiliki angkatan tersebut pada relasi maupun kolom lama.
    $kategoriTersedia = KategoriTagihan::with('angkatans')
        ->when($this->angkatan_target && $this->angkatan_target !== 'semua', function ($query) {
            $angkatan = (int) $this->angkatan_target;

            $query->where(function ($scope) use ($angkatan) {
                $scope->where(function ($all) {
                    $all->whereNull('angkatan')->whereDoesntHave('angkatans');
                })
                    ->orWhere('angkatan', $angkatan)
                    ->orWhereHas('angkatans', fn ($q) => $q->where('angkatan', $angkatan));
            });
        })
        ->get();

    return view('livewire.keuangan.tagihan', [
        'daftar_tagihan' => TagihanMahasiswa::with(['mahasiswa', 'kategori'])->latest()->paginate(10),
        'daftar_kategori' => $kategoriTersedia,
        'daftar_angkatan' => Mahasiswa::select('angkatan')->whereNotNull('angkatan')->distinct()->orderBy('angkatan')->get()
    ])->layout('layouts.app');
}
}
