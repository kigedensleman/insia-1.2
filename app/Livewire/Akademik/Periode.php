<?php

namespace App\Livewire\Akademik;

use Livewire\Component;
use App\Models\PeriodeAkademik;
use App\Models\TagihanMahasiswa;

class Periode extends Component
{
    // Semester akademik kampus/periode berjalan, bukan semester tempuh mahasiswa.
    public $tahun_ajaran, $semester_kampus, $periode_id;
    public $is_edit = false;

    public function simpan()
    {
        $this->validate([
            'tahun_ajaran' => 'required|regex:/^\d{4}\/\d{4}$/',
            'semester_kampus' => 'required|in:Ganjil,Genap',
        ]);

        // PROTEKSI DUPLIKAT: Cek apakah kombinasi tahun & semester sudah ada (kecuali data yang sedang diedit)
        $cekAda = PeriodeAkademik::where('tahun_ajaran', $this->tahun_ajaran)
            ->where('semester', $this->semester_kampus)
            ->where('id', '!=', $this->periode_id)
            ->exists();

        if ($cekAda) {
            session()->flash('error', "Gagal! Periode {$this->tahun_ajaran} - {$this->semester_kampus} sudah terdaftar.");
            return;
        }

        PeriodeAkademik::updateOrCreate(
            ['id' => $this->periode_id],
            [
                'tahun_ajaran' => $this->tahun_ajaran,
                // Kolom database tetap bernama semester untuk kompatibilitas data lama.
                'semester' => $this->semester_kampus,
            ]
        );

        $pesan = $this->is_edit ? 'Periode berhasil diperbarui.' : 'Periode akademik berhasil ditambahkan.';
        session()->flash('pesan', $pesan);
        
        $this->batal(); // Reset form
    }

    public function edit($id)
    {
        $p = PeriodeAkademik::findOrFail($id);
        $this->periode_id = $p->id;
        $this->tahun_ajaran = $p->tahun_ajaran;
        $this->semester_kampus = $p->semester;
        $this->is_edit = true;
    }

    public function batal()
    {
        $this->reset(['tahun_ajaran', 'semester_kampus', 'periode_id', 'is_edit']);
    }

    public function setAktif($id)
    {
        PeriodeAkademik::where('status', true)->update(['status' => false]);
        PeriodeAkademik::find($id)->update(['status' => true]);
        session()->flash('pesan', 'Periode aktif berhasil diperbarui.');
    }

    public function hapus($id)
    {
        $p = PeriodeAkademik::find($id);
        $adaTagihan = TagihanMahasiswa::where('periode_akademik_id', $id)->exists();

        if ($adaTagihan) {
            session()->flash('error', "Gagal! Periode ini tidak bisa dihapus karena sudah ada data tagihan di dalamnya.");
            return;
        }

        $p->delete();
        session()->flash('pesan', 'Periode berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.akademik.periode', [
            'daftar_periode' => PeriodeAkademik::latest()->get()
        ])->layout('layouts.app');
    }
}
