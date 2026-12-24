<?php

namespace App\Services;

use App\Models\Mahasiswa;
use App\Models\TagihanMahasiswa;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class MutasiMahasiswaService
{
    public function mutasikan(int $mahasiswaId, bool $hapusTunggakan, string $alasan, User $operator): int
    {
        return DB::transaction(function () use ($mahasiswaId, $hapusTunggakan, $alasan, $operator) {
            $mahasiswa = Mahasiswa::whereKey($mahasiswaId)->lockForUpdate()->firstOrFail();
            if ($mahasiswa->status === 'mutasi') {
                throw new \RuntimeException('Mahasiswa ini sudah berstatus mutasi.');
            }

            $jumlahDihapus = $hapusTunggakan
                ? $this->arsipkanTunggakan($mahasiswa, $alasan, $operator)
                : 0;

            $mahasiswa->status = 'mutasi';
            $mahasiswa->alasan_mutasi = trim($alasan);
            $mahasiswa->save();

            return $jumlahDihapus;
        });
    }

    /**
     * Menghapus tunggakan mahasiswa yang sudah dimutasi sebelumnya.
     */
    public function hapusTunggakan(int $mahasiswaId, string $alasan, User $operator): int
    {
        return DB::transaction(function () use ($mahasiswaId, $alasan, $operator) {
            $mahasiswa = Mahasiswa::whereKey($mahasiswaId)->lockForUpdate()->firstOrFail();
            if ($mahasiswa->status !== 'mutasi') {
                throw new \RuntimeException('Tunggakan hanya dapat dihapus untuk mahasiswa berstatus mutasi.');
            }

            return $this->arsipkanTunggakan($mahasiswa, $alasan, $operator);
        });
    }

    /**
     * Tagihan diarsipkan, bukan dihapus permanen. Pembayaran yang sudah diterima
     * dan catatan kasnya tidak disentuh agar saldo tetap sesuai uang yang ada.
     */
    private function arsipkanTunggakan(Mahasiswa $mahasiswa, string $alasan, User $operator): int
    {
        if ($operator->peran !== 'superadmin') {
            throw new \RuntimeException('Hanya superadmin yang dapat menghapus tunggakan.');
        }

        $tunggakan = TagihanMahasiswa::where('mahasiswa_id', $mahasiswa->id_mhs)
            ->whereIn('status', ['belum_bayar', 'sebagian'])
            ->lockForUpdate()
            ->get();

        if ($tunggakan->contains(fn ($tagihan) => $tagihan->bukti_pembayaran !== null)) {
            throw new \RuntimeException('Masih ada bukti transfer yang belum dikonfirmasi. Proses dulu di Konfirmasi Pembayaran agar uangnya tercatat.');
        }

        foreach ($tunggakan as $tagihan) {
            $tagihan->alasan_penghapusan = 'Mutasi mahasiswa: ' . trim($alasan);
            $tagihan->dihapus_oleh = $operator->id;
            $tagihan->save();
            $tagihan->delete();
        }

        return $tunggakan->count();
    }
}
