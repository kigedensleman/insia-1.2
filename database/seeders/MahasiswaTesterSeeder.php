<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use Illuminate\Support\Facades\Hash;

class MahasiswaTesterSeeder extends Seeder
{
  public function run(): void
{
    // 1. Bersihkan data lama jika email atau NIM ini sudah ada
    // Ini agar tidak terjadi error "Duplicate Entry" saat seeder dijalankan ulang
    \App\Models\User::where('email', 'mahasiswa@test.com')->delete();
    \App\Models\Mahasiswa::where('nim', '2024001')->delete();

    // 2. Pastikan ada minimal satu Program Studi
    $prodi = \App\Models\ProgramStudi::first() ?? \App\Models\ProgramStudi::create([
        'nama_prodi' => 'Teknik Informatika',
        'kode_prodi' => 'TI01'
    ]);

    // 3. Buat Akun Login di tabel Users
    $user = \App\Models\User::create([
        'name' => 'Budi Mahasiswa',
        'email' => 'mahasiswa@test.com',
        'password' => \Illuminate\Support\Facades\Hash::make('password'),
        'peran' => 'mahasiswa',
    ]);

    // 4. Hubungkan ke tabel Mahasiswa
    \App\Models\Mahasiswa::create([
        'user_id' => $user->id,
        'program_studi_id' => $prodi->id,
        'nim' => '2024001',
        'nama_lengkap' => 'Budi Mahasiswa',
        'angkatan' => 2024,
        'status' => 'aktif',
    ]);
}
}