<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->enum('status', ['aktif', 'non-aktif', 'cuti', 'mutasi'])->default('aktif')->change();
        });
    }

    public function down(): void
    {
        \Illuminate\Support\Facades\DB::table('mahasiswa')->where('status', 'mutasi')->update(['status' => 'non-aktif']);

        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->enum('status', ['aktif', 'non-aktif', 'cuti'])->default('aktif')->change();
        });
    }
};
