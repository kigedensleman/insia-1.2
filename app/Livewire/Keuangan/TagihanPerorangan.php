<?php
namespace App\Livewire\Keuangan;

use Livewire\Component;
use App\Models\Mahasiswa;
use App\Models\KategoriTagihan;
use App\Models\TagihanMahasiswa;
use Livewire\WithPagination;

class TagihanPerorangan extends Component
{
    use WithPagination;

    public $mahasiswa_id;
    public $nama_mahasiswa_terpilih;
    public $kategori_id;
    public $cari_mahasiswa = '';
    
    // Properti baru untuk navigasi keyboard
    public $index_aktif = -1;
    public $hasil_pencarian = [];
    public $periode_id;
    public $jumlah_semester = 8;

    public function mount()
{
    // Default tetap ke periode yang aktif
    $periodeAktif = \App\Models\PeriodeAkademik::where('status', true)->first();
    $this->periode_id = $periodeAktif ? $periodeAktif->id : null;
}

    // Fungsi saat input diketik
    public function updatedCariMahasiswa()
    {
        $this->index_aktif = -1; // Reset pilihan saat mengetik ulang
        
        if (strlen($this->cari_mahasiswa) > 1) {
            $this->hasil_pencarian = Mahasiswa::where('nama_lengkap', 'like', '%'.$this->cari_mahasiswa.'%')
                                    ->orWhere('nim', 'like', '%'.$this->cari_mahasiswa.'%')
                                    ->limit(5)
                                    ->get()
                                    ->toArray(); // Ubah ke array agar mudah dikelola indexnya
        } else {
            $this->hasil_pencarian = [];
        }
    }

    // Navigasi Panah Bawah
    public function pilihBerikutnya()
    {
        if (count($this->hasil_pencarian) > 0) {
            if ($this->index_aktif < count($this->hasil_pencarian) - 1) {
                $this->index_aktif++;
            } else {
                $this->index_aktif = 0; // Balik ke paling atas
            }
        }
    }

    // Navigasi Panah Atas
    public function pilihSebelumnya()
    {
        if (count($this->hasil_pencarian) > 0) {
            if ($this->index_aktif > 0) {
                $this->index_aktif--;
            } else {
                $this->index_aktif = count($this->hasil_pencarian) - 1; // Balik ke paling bawah
            }
        }
    }

    // Pilih dengan tombol Enter
    public function pilihEnter()
    {
        if (isset($this->hasil_pencarian[$this->index_aktif])) {
            $mhs = $this->hasil_pencarian[$this->index_aktif];
            $this->pilihMahasiswa($mhs['id'], $mhs['nama_lengkap']);
        }
    }

    public function pilihMahasiswa($id, $nama)
    {
        $this->mahasiswa_id = $id;
        $this->nama_mahasiswa_terpilih = $nama;
        $this->cari_mahasiswa = $nama;
        $this->hasil_pencarian = []; // Tutup daftar
        $this->index_aktif = -1;
    }

public function simpan()
{
    $this->validate([
        'mahasiswa_id' => 'required',
        'kategori_id' => 'required',
    ]);

    $kategori = KategoriTagihan::findOrFail($this->kategori_id);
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

    $tagihanKe = $kategori->jenis_tagihan === 'fleksibel'
        ? ((int) TagihanMahasiswa::where('mahasiswa_id', $this->mahasiswa_id)
            ->where('kategori_tagihan_id', $this->kategori_id)->max('tagihan_ke') + 1)
        : null;

    // Biaya sekali/per semester hanya boleh dibuat satu kewajiban global.
    $duplikat = \App\Models\TagihanMahasiswa::where('mahasiswa_id', $this->mahasiswa_id)
                ->where('kategori_tagihan_id', $this->kategori_id)
                ->exists();

    if ($duplikat && $kategori->jenis_tagihan !== 'fleksibel') {
        session()->flash('error', 'Mahasiswa ini sudah memiliki tagihan tersebut pada periode yang dipilih.');
        return;
    }

    \App\Models\TagihanMahasiswa::create([
        'mahasiswa_id' => $this->mahasiswa_id,
        'kategori_tagihan_id' => $this->kategori_id,
        'periode_akademik_id' => null,
        'total_nominal' => $totalNominal,
        'total_dibayar' => 0,
        'sisa_nominal' => $totalNominal,
        'jumlah_semester' => $jumlahSemester,
        'semester_mulai' => 1,
        'semester_selesai' => $jumlahSemester,
        'tagihan_ke' => $tagihanKe,
        'sumber_tagihan' => 'perorangan',
        'status' => 'belum_bayar',
        'tanggal_tagihan' => now(),
    ]);

    $this->reset(['mahasiswa_id', 'kategori_id', 'cari_mahasiswa', 'jumlah_semester']);
    $this->jumlah_semester = 8;
    session()->flash('pesan', 'Tagihan tunggakan berhasil dibuat.');
}

// Jangan lupa di render() tambahkan data semua periode
public function render()
{
    return view('livewire.keuangan.tagihan-perorangan', [
        'daftar_kategori' => \App\Models\KategoriTagihan::all(),
        'daftar_periode' => [],
        'riwayat_tagihan' => \App\Models\TagihanMahasiswa::with(['mahasiswa', 'kategori', 'periode'])->latest()->paginate(10)
    ])->layout('layouts.app');
}

}
