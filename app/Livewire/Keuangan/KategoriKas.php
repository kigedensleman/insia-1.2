<?php

namespace App\Livewire\Keuangan;

use Livewire\Component;
use App\Models\KategoriKas as ModelKategori;

class KategoriKas extends Component
{
  public $nama_kategori, $jenis = 'keluar', $id_edit;

public function simpan()
{
    $this->validate([
        'nama_kategori' => 'required|min:3',
        'jenis' => 'required|in:masuk,keluar',
    ]);

    \App\Models\KategoriKas::updateOrCreate(
        ['id' => $this->id_edit],
        [
            'nama_kategori' => $this->nama_kategori,
            'jenis' => $this->jenis,
        ]
    );

    $this->reset(['nama_kategori', 'id_edit']);
    session()->flash('pesan', 'Kategori berhasil disimpan.');
}

    public function edit($id)
    {
        $data = ModelKategori::find($id);
        $this->id_edit = $data->id;
        $this->nama_kategori = $data->nama_kategori;
    }

   public function hapus($id)
{
    $kategori = \App\Models\KategoriKas::find($id);

    // CEK APAKAH SUDAH DIGUNAKAN DI TRANSAKSI KAS
    $jumlahTransaksi = \App\Models\KasUmum::where('kategori_kas_id', $id)->count();

    if ($jumlahTransaksi > 0) {
        session()->flash('error', "Kategori '{$kategori->nama_kategori}' tidak bisa dihapus karena sudah digunakan dalam $jumlahTransaksi transaksi.");
        return;
    }

    $kategori->delete();
    session()->flash('pesan', 'Kategori berhasil dihapus.');
}

    public function render()
    {
        return view('livewire.keuangan.kategori-kas', [
            'daftar_kategori' => ModelKategori::all()
        ])->layout('layouts.app');
    }
}