<?php

namespace App\Livewire\Akademik;

use Livewire\Component;
use App\Models\ProgramStudi;
use App\Models\Mahasiswa;
use Livewire\WithPagination;

class Prodi extends Component
{
    use WithPagination;

    public $nama_prodi, $kode_prodi, $prodi_id;
    public $is_used = false; // Menandai apakah prodi sudah digunakan mahasiswa

    public function simpan()
    {
        $this->validate([
            // Jika sedang edit, abaikan validasi unik untuk ID yang sedang diproses
            'kode_prodi' => 'required|unique:program_studi,kode_prodi,' . $this->prodi_id,
            'nama_prodi' => 'required|min:3',
        ]);

        // Cari data prodi jika sedang edit, atau buat instance baru jika tambah
        $prodi = ProgramStudi::updateOrCreate(
            ['id' => $this->prodi_id],
            [
                'nama_prodi' => $this->nama_prodi,
                'kode_prodi' => $this->kode_prodi,
            ]
        );

        $pesan = $this->prodi_id ? 'Program Studi berhasil diperbarui!' : 'Program Studi berhasil ditambahkan!';
        
        $this->batal(); // Reset form
        session()->flash('pesan', $pesan);
    }

    public function edit($id)
    {
        $prodi = ProgramStudi::findOrFail($id);
        $this->prodi_id = $prodi->id;
        $this->nama_prodi = $prodi->nama_prodi;
        $this->kode_prodi = $prodi->kode_prodi;

        // Cek apakah prodi ini sudah digunakan mahasiswa
        $this->is_used = Mahasiswa::where('program_studi_id', $id)->exists();
    }

    public function batal()
    {
        $this->reset(['nama_prodi', 'kode_prodi', 'prodi_id', 'is_used']);
    }

    public function hapus($id)
    {
        $prodi = ProgramStudi::find($id);
        $jumlahMahasiswa = Mahasiswa::where('program_studi_id', $id)->count();

        if ($jumlahMahasiswa > 0) {
            session()->flash('error', "Gagal Hapus! Prodi '{$prodi->nama_prodi}' sudah digunakan oleh $jumlahMahasiswa mahasiswa.");
            return;
        }

        $prodi->delete();
        session()->flash('pesan', 'Program Studi berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.akademik.prodi', [
            'daftar_prodi' => ProgramStudi::latest()->paginate(10)
        ])->layout('layouts.app');
    }
}