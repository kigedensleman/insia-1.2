<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\TagihanMahasiswa;
use App\Models\PeriodeAkademik;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class LaporanCetakController extends Controller
{
    public function cetak(Request $request)
    {
        // 1. Ambil ID Periode dari URL
        $periode_id = $request->query('periode_id');

        if (!$periode_id) {
            return "Error: ID Periode tidak ditemukan dalam permintaan.";
        }

        // 2. Ambil data periode
        $periode = PeriodeAkademik::find($periode_id);
        if (!$periode) {
            return "Error: Data Periode dengan ID $periode_id tidak ditemukan di database.";
        }

        // 3. Ambil data statistik prodi
        $laporan_prodi = ProgramStudi::all()->map(function ($prodi) use ($periode_id) {
            // Kita hitung langsung nominalnya
            $query = TagihanMahasiswa::where('periode_akademik_id', $periode_id)
                ->whereHas('mahasiswa', function($q) use ($prodi) {
                    $q->where('program_studi_id', $prodi->id);
                });

            // Ambil semua data untuk periode ini untuk dihitung nominalnya
            $allData = $query->get();
            
            $total = 0;
            $lunas = 0;

            foreach($allData as $data) {
                $nominal = $data->total_harus_bayar;
                $total += $nominal;
                $lunas += (float) ($data->total_dibayar ?? 0);
            }

            return [
                'nama_prodi' => $prodi->nama_prodi,
                'total' => $total,
                'lunas' => $lunas,
                'tunggakan' => $total - $lunas,
            ];
        });

        // 4. Pastikan view dikembalikan
        return view('keuangan.laporan-cetak', [
            'laporan_prodi' => $laporan_prodi,
            'periode' => $periode
        ]);
    }



// Tambahkan fungsi ini di dalam class LaporanCetakController:
public function cetakTunggakan(Request $request, $periode_id, $mahasiswa_id = null)
{
    $periode = PeriodeAkademik::findOrFail($periode_id);
    $angkatan = $request->query('angkatan');

    // Jika mahasiswa_id ada, cetak perorangan. Jika tidak ada, cetak semua yang nunggak.
    $query = Mahasiswa::with(['prodi', 'tagihan' => function($q) use ($periode_id) {
        $q->where('periode_akademik_id', $periode_id)
            ->whereIn('status', ['belum_bayar', 'sebagian'])
            ->with(['kategori', 'periode', 'pembayaran']);
    }])->when($angkatan && $angkatan !== 'semua', function ($q) use ($angkatan) {
        $q->where('angkatan', $angkatan);
    })->whereHas('tagihan', function($q) use ($periode_id) {
        $q->where('periode_akademik_id', $periode_id)->whereIn('status', ['belum_bayar', 'sebagian']);
    });

    if ($mahasiswa_id) {
        $query->where('id_mhs', $mahasiswa_id);
    }

    $daftar_tunggakan = $query->get();

    if ($daftar_tunggakan->isEmpty()) {
        return "Tidak ada data tunggakan untuk dicetak.";
    }

    return view('keuangan.cetak-tunggakan', compact('daftar_tunggakan', 'periode'));
}

}
