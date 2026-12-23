<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\PeriodeAkademik;
use App\Models\ProgramStudi;
use App\Services\LaporanGlobalService;
use Illuminate\Http\Request;

class LaporanGlobalController extends Controller
{
    public function cetak(Request $request, LaporanGlobalService $service)
    {
        $filters = [
            'periode_id' => $request->query('periode_id', 'semua'),
            'angkatan' => $request->query('angkatan', 'semua'),
            'program_studi_id' => $request->query('program_studi_id', 'semua'),
            'status_tagihan' => $request->query('status_tagihan', 'semua'),
            'sumber_kas' => $request->query('sumber_kas', 'semua'),
            'jenis_kas' => $request->query('jenis_kas', 'semua'),
            'tanggal_mulai' => $request->query('tanggal_mulai'),
            'tanggal_selesai' => $request->query('tanggal_selesai'),
            'cari' => $request->query('cari', ''),
        ];

        $jenis = $request->query('jenis_laporan', 'semua');

        return view('keuangan.laporan-global-cetak', [
            'jenis_laporan' => $jenis,
            'filters' => $filters,
            'ringkasan' => $service->summary($filters),
            'tagihan' => $jenis === 'semua' || $jenis === 'tagihan' ? $service->tagihan($filters)->get() : collect(),
            'pembayaran' => $jenis === 'semua' || $jenis === 'pembayaran' ? $service->pembayaran($filters)->get() : collect(),
            'kas' => $jenis === 'semua' || $jenis === 'kas' ? $service->kas($filters)->get() : collect(),
            'periode' => $filters['periode_id'] !== 'semua' ? PeriodeAkademik::find($filters['periode_id']) : null,
            'prodi' => $filters['program_studi_id'] !== 'semua' ? ProgramStudi::find($filters['program_studi_id']) : null,
        ]);
    }
}
