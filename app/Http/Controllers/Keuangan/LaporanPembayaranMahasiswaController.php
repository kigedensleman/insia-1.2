<?php

namespace App\Http\Controllers\Keuangan;

use App\Models\Mahasiswa;
use App\Models\TagihanMahasiswa;
use Illuminate\View\View;

class LaporanPembayaranMahasiswaController
{
    public function cetak(int $mahasiswa): View
    {
        $dataMahasiswa = Mahasiswa::with('prodi')->findOrFail($mahasiswa);
        $tagihan = TagihanMahasiswa::with(['kategori', 'periode', 'pembayaran' => fn ($query) => $query
            ->where('status', '!=', 'dibatalkan')->orderBy('tanggal_bayar')->orderBy('id')])
            ->where('mahasiswa_id', $dataMahasiswa->id_mhs)
            ->orderBy('created_at')->orderBy('id')->get();

        $totalTagihan = $tagihan->sum(fn ($item) => (float) $item->total_harus_bayar);
        $totalDibayar = $tagihan->sum(fn ($item) => (float) $item->pembayaran->sum('nominal'));
        $totalSisa = $tagihan->sum(fn ($item) => max(0, (float) $item->total_harus_bayar - (float) $item->pembayaran->sum('nominal')));

        return view('keuangan.laporan-pembayaran-mahasiswa-cetak', compact(
            'dataMahasiswa', 'tagihan', 'totalTagihan', 'totalDibayar', 'totalSisa'
        ));
    }
}
