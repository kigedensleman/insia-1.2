<?php

namespace App\Imports;

use App\Models\Mahasiswa;
use App\Models\User;
use App\Models\ProgramStudi;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class MahasiswaImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    public int $berhasil = 0;
    public int $ditambahkan = 0;
    public int $diperbarui = 0;
    public int $dilewati = 0;
    public array $catatan = [];

    public function model(array $row)
    {
        // ID MHS boleh kosong untuk data baru karena dibuat otomatis oleh database.
        $idMhs = !empty($row['id_mhs']) ? (int) $row['id_mhs'] : null;
        $nim = trim((string) ($row['nim'] ?? '')) ?: null;
        $nama = trim((string) ($row['nama_lengkap'] ?? ''));
        $namaProdi = trim((string) ($row['program_studi'] ?? ''));
        $angkatan = $row['angkatan'] ?? null;
        $statusAsli = trim((string) ($row['status'] ?? 'aktif')) ?: 'aktif';
        // Excel sering mengubah kapitalisasi atau format penulisan status.
        // Simpan dalam format yang dipakai database agar "Aktif", "AKTIF",
        // dan "aktif" diperlakukan sebagai nilai yang sama.
        $status = mb_strtolower($statusAsli);
        $status = preg_replace('/[\s_]+/', '-', $status);
        $status = match ($status) {
            'active' => 'aktif',
            'nonaktif' => 'non-aktif',
            default => $status,
        };

        if (!$nama || !$namaProdi || !is_numeric($angkatan)) {
            return $this->lewati('Kolom wajib kosong: nama_lengkap, program_studi, atau angkatan.');
        }

        if (!in_array($status, ['aktif', 'non-aktif', 'cuti'], true)) {
            return $this->lewati("Status '{$statusAsli}' tidak valid. Gunakan Aktif, Non-Aktif, atau Cuti.");
        }

        // 1. Cari ID Program Studi berdasarkan nama yang diketik di Excel
        $prodi = ProgramStudi::whereRaw('LOWER(nama_prodi) = ?', [strtolower($namaProdi)])->first();
        
        if (!$prodi) return $this->lewati("Program studi '{$namaProdi}' tidak ditemukan.");

        // Jika ID MHS diisi, update data tersebut. Jika tidak, cocokkan NIM.
        $mahasiswa = $idMhs ? Mahasiswa::find($idMhs) : null;
        if ($idMhs && !$mahasiswa) return $this->lewati("ID MHS {$idMhs} tidak ditemukan.");

        // Data tanpa NIM tetap harus idempotent ketika file yang sama diunggah
        // ulang. Gunakan kombinasi data akademik sebagai pencocokan sementara.
        // Untuk nama yang sama pada prodi dan angkatan yang sama, gunakan id_mhs
        // dari hasil export pada upload berikutnya agar tidak salah memilih.
        if (!$mahasiswa && !$nim) {
            $kunciNama = mb_strtolower(trim($nama));
            $mahasiswa = Mahasiswa::whereNull('nim')
                ->where('program_studi_id', $prodi->id)
                ->where('angkatan', (int) $angkatan)
                ->whereRaw('LOWER(TRIM(nama_lengkap)) = ?', [$kunciNama])
                ->first();
        }

        if (!$mahasiswa && $nim) {
            $mahasiswa = Mahasiswa::where('nim', $nim)->first();
        }

        if ($nim && Mahasiswa::where('nim', $nim)
            ->when($mahasiswa, fn ($q) => $q->where('id_mhs', '!=', $mahasiswa->id_mhs))
            ->exists()) {
            return $this->lewati("NIM '{$nim}' sudah digunakan.");
        }

        // 3. Buat akun login hanya untuk data yang sudah memiliki NIM.
        $user = $mahasiswa?->user;
        if ($nim) {
            $user = $user ?: User::where('email', $nim . '@kampus.ac.id')->first();
            $user = $user ?: new User();
            $user->fill([
                'name' => $nama,
                'email' => $nim . '@kampus.ac.id',
                'password' => Hash::make($nim),
                'peran' => 'mahasiswa',
            ]);
            $user->save();
        } else {
            $user = null;
        }

        // 4. Simpan Data Mahasiswa
        $dataLama = $mahasiswa?->exists === true;
        $mahasiswa = $mahasiswa ?: new Mahasiswa();
        $mahasiswa->fill([
            'user_id'          => $user?->id,
            'program_studi_id' => $prodi->id,
            'nim'              => $nim,
            'nama_lengkap'     => $nama,
            'angkatan'         => (int) $angkatan,
            'status'           => $status,
        ]);

        $this->berhasil++;
        $dataLama ? $this->diperbarui++ : $this->ditambahkan++;
        return $mahasiswa;
    }

    private function lewati(string $alasan): ?Mahasiswa
    {
        $this->dilewati++;
        if (count($this->catatan) < 10) {
            $this->catatan[] = $alasan;
        }
        return null;
    }
}
