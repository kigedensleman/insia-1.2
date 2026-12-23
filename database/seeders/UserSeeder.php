<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Akun Admin IT
        User::firstOrCreate(
            ['email' => 'admin@test.com'],
            ['name' => 'Admin IT', 'password' => Hash::make('password'), 'peran' => 'admin']
        );

        // Akun Staff Akademik
        User::firstOrCreate(
            ['email' => 'akademik@test.com'],
            ['name' => 'Staff Akademik', 'password' => Hash::make('password'), 'peran' => 'akademik']
        );

        // Akun Staff Keuangan
        User::firstOrCreate(
            ['email' => 'keuangan@test.com'],
            ['name' => 'Staff Keuangan', 'password' => Hash::make('password'), 'peran' => 'keuangan']
        );

        // Akun Superadmin
        User::firstOrCreate(
            ['email' => 'superadmin@test.com'],
            ['name' => 'Superadmin', 'password' => Hash::make('password'), 'peran' => 'superadmin']
        );

        // Akun Kasir
        User::firstOrCreate(
            ['email' => 'kasir@test.com'],
            ['name' => 'Kasir', 'password' => Hash::make('password'), 'peran' => 'kasir']
        );
    }
}