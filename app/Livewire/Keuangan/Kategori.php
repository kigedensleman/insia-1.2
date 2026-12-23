<?php

namespace App\Livewire\Keuangan;

use Livewire\Component;
use App\Models\KategoriTagihan;
use App\Models\Mahasiswa;
use App\Models\TagihanMahasiswa;

class Kategori extends Component
{
    // Pastikan semua variabel ini ada
    public $nama_kategori, $nominal, $angkatan, $jenis_tagihan = 'per_semester', $jumlah_semester, $jumlah_tahun, $id_edit;
    public array $angkatans = [];

public function simpan()
{
    // 1. Validasi dasar
    $this->validate([
        'nama_kategori' => 'required|min:2',
        'nominal' => 'required|numeric|min:0',
        'jenis_tagihan' => 'required|in:per_semester,per_tahun,sekali,fleksibel',
        'jumlah_semester' => 'nullable|required_if:jenis_tagihan,per_semester|integer|min:1',
        'jumlah_tahun' => 'nullable|required_if:jenis_tagihan,per_tahun|integer|min:1',
        'angkatan' => 'nullable',
        'angkatans' => 'nullable|array',
        'angkatans.*' => 'integer',
    ]);

    $jumlahSemester = $this->jumlah_semester !== null && $this->jumlah_semester !== ''
        ? (int) $this->jumlah_semester
        : null;
    $jumlahTahun = $this->jumlah_tahun !== null && $this->jumlah_tahun !== ''
        ? (int) $this->jumlah_tahun
        : null;

    if ($this->jenis_tagihan === 'per_tahun' && (!$jumlahTahun || $jumlahTahun < 1)) {
        $this->addError('jumlah_tahun', 'Jumlah Tahun wajib diisi minimal 1.');
        return;
    }

    $angkatans = collect($this->angkatans)->filter(fn ($value) => $value !== '' && $value !== null)
        ->map(fn ($value) => (int) $value)->unique()->sort()->values()->all();

    // Cegah kategori dengan nama dan cakupan angkatan yang sama.
    $kategoriSerupa = KategoriTagihan::with('angkatans')
        ->where('nama_kategori', $this->nama_kategori)
        ->when($this->id_edit, fn ($query) => $query->where('id', '!=', $this->id_edit))
        ->get();
    foreach ($kategoriSerupa as $serupa) {
        $scopeLama = $serupa->angkatans->pluck('angkatan')->map(fn ($v) => (int) $v)->sort()->values()->all();
        if (!$scopeLama && $serupa->angkatan !== null) $scopeLama = [(int) $serupa->angkatan];
        if ($scopeLama === $angkatans) {
            $pesanAngkatan = $angkatans ? implode(', ', $angkatans) : 'Semua Angkatan';
            session()->flash('error', "Gagal! Kategori '{$this->nama_kategori}' untuk {$pesanAngkatan} sudah ada.");
            return;
        }
    }

    // 3. Jika lolos pengecekan, baru simpan/update
    try {
        $kategori = $this->id_edit
            ? KategoriTagihan::findOrFail($this->id_edit)
            : new KategoriTagihan();
        $kategori->nama_kategori = $this->nama_kategori;
        $kategori->nominal = $this->nominal;
        $kategori->jenis_tagihan = $this->jenis_tagihan;
        $kategori->jumlah_semester = $this->jenis_tagihan === 'per_semester' ? $jumlahSemester : null;
        $kategori->jumlah_tahun = $this->jenis_tagihan === 'per_tahun' ? $jumlahTahun : null;
        // Kolom lama dipertahankan untuk kompatibilitas data lama.
        $kategori->angkatan = count($angkatans) === 1 ? $angkatans[0] : null;
        $kategori->save();
        $kategori->refresh();

        if ($this->jenis_tagihan === 'per_tahun' && (int) $kategori->jumlah_tahun !== $jumlahTahun) {
            session()->flash('error', "Gagal menyimpan Jumlah Tahun pada kategori ID {$kategori->id}. Nilai yang diterima server: " . var_export($jumlahTahun, true) . '.');
            return;
        }
        // Relasi angkatan menggunakan HasMany, jadi pilihan lama dihapus
        // lalu dibuat ulang sesuai pilihan pada form.
        $kategori->angkatans()->delete();
        if ($angkatans) {
            $kategori->angkatans()->createMany(
                array_map(fn ($tahun) => ['angkatan' => $tahun], $angkatans)
            );
        }

        $pesan = $this->id_edit ? 'Kategori biaya berhasil diperbarui.' : 'Kategori biaya berhasil disimpan.';
        
        $this->batal(); 
        session()->flash('pesan', $pesan);

    } catch (\Exception $e) {
        session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}

    public function edit($id)
    {
        $kat = KategoriTagihan::findOrFail($id);
        $this->id_edit = $kat->id;
        $this->nama_kategori = $kat->nama_kategori;
        $this->nominal = $kat->nominal;
        $this->jenis_tagihan = $kat->jenis_tagihan ?: 'per_semester';
        $this->jumlah_semester = $kat->jumlah_semester;
        $this->jumlah_tahun = $kat->jumlah_tahun;
        $this->angkatan = $kat->angkatan; // Mengambil nilai angkatan
        $this->angkatans = $kat->angkatans->pluck('angkatan')->map(fn ($v) => (string) $v)->all();
        if (!$this->angkatans && $kat->angkatan !== null) $this->angkatans = [(string) $kat->angkatan];
    }

    public function batal()
    {
        $this->reset(['nama_kategori', 'nominal', 'angkatan', 'angkatans', 'jenis_tagihan', 'jumlah_semester', 'jumlah_tahun', 'id_edit']);
    }

    public function hapus($id)
    {
        $kategori = KategoriTagihan::find($id);
        $jumlahPenggunaan = TagihanMahasiswa::where('kategori_tagihan_id', $id)->count();

        if ($jumlahPenggunaan > 0) {
            session()->flash('error', "Gagal Hapus! Kategori '{$kategori->nama_kategori}' sudah digunakan oleh $jumlahPenggunaan data tagihan.");
            return;
        }

        $kategori->delete();
        session()->flash('pesan', 'Kategori berhasil dihapus.');
    }

    public function render()
    {
        // Ambil daftar angkatan dari database agar dropdown otomatis terisi
        $daftar_angkatan_tersedia = Mahasiswa::select('angkatan')
                                    ->whereNotNull('angkatan')
                                    ->distinct()
                                    ->orderBy('angkatan', 'desc')
                                    ->pluck('angkatan');

        return view('livewire.keuangan.kategori', [
            'daftar_kategori' => KategoriTagihan::with('angkatans')->latest()->get(),
            'options_angkatan' => $daftar_angkatan_tersedia
        ])->layout('layouts.app');
    }
}
