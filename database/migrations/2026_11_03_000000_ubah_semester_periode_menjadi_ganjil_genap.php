<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Simpan label yang jelas untuk periode kampus. Nilai lama 1 = Ganjil,
        // sedangkan 2 = Genap. Kolom dibuat string agar tidak membingungkan
        // dengan semester tempuh mahasiswa.
        Schema::table('periode_akademik', function (Blueprint $table) {
            $table->string('semester')->change();
        });

        DB::table('periode_akademik')->where('semester', '1')->update(['semester' => 'Ganjil']);
        DB::table('periode_akademik')->where('semester', '2')->update(['semester' => 'Genap']);
    }

    public function down(): void
    {
        DB::table('periode_akademik')->where('semester', 'Ganjil')->update(['semester' => '1']);
        DB::table('periode_akademik')->where('semester', 'Genap')->update(['semester' => '2']);

        Schema::table('periode_akademik', function (Blueprint $table) {
            $table->unsignedInteger('semester')->change();
        });
    }
};
