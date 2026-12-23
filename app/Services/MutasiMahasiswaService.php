<?php

namespace App\Services;

use App\Models\Mahasiswa;
use App\Models\TagihanMahasiswa;
use Illuminate\Support\Facades\DB;

class MutasiMahasiswaService
{
    public function mutasikan(int $mahasiswaId, bool $hapusTunggakan, string $alasan): int
    {
        return DB::transaction(function () use ($mahasiswaId, $hapusTunggakan, $alasan) {
            $mahasiswa = Mahasiswa::whereKey($mahasiswaId)->lockForUpdate()->firstOrFail();
            if ($mahasiswa->status === 'mutasi') {
                throw new \RuntimeException('Mahasiswa ini sudah berstatus mutasi.');
            }

            $jumlahDihapus = 0;
            if ($hapusTunggakan) {
                $perubahanBku = app(PerubahanBkuService::class);
                // Penghapusan transaksi bersama dapat membuka tunggakan tagihan lain
                // pada mahasiswa yang sama. Ulangi sampai semua tunggakan bersih.
                while (true) {
                    $tagihanTertunggak = TagihanMahasiswa::where('mahasiswa_id', $mahasiswa->id_mhs)
                        ->whereIn('status', ['belum_bayar', 'sebagian'])
                        ->lockForUpdate()
                        ->get(['id']);
                    if ($tagihanTertunggak->isEmpty()) {
                        break;
                    }

                    foreach ($tagihanTertunggak as $tagihan) {
                        $perubahanBku->hapusTagihanPermanen((int) $tagihan->id);
                        $jumlahDihapus++;
                    }
                }
            }

            $mahasiswa->status = 'mutasi';
            $mahasiswa->alasan_mutasi = trim($alasan);
            $mahasiswa->save();

            return $jumlahDihapus;
        });
    }
}
