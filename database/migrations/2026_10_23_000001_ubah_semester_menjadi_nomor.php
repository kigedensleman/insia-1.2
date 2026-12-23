<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pertahankan data lama saat mengubah enum Ganjil/Genap menjadi nomor.
        DB::statement("UPDATE periode_akademik SET semester = CASE
            WHEN LOWER(semester) = 'ganjil' THEN 1
            WHEN LOWER(semester) = 'genap' THEN 2
            ELSE semester
        END");

        Schema::table('periode_akademik', function (Blueprint $table) {
            $table->unsignedInteger('semester')->change();
        });
    }

    public function down(): void
    {
        // Gunakan string agar nomor semester di atas 2 tetap dapat dipulihkan.
        Schema::table('periode_akademik', function (Blueprint $table) {
            $table->string('semester')->change();
        });

        DB::statement("UPDATE periode_akademik SET semester = CASE
            WHEN semester = '1' THEN 'Ganjil'
            WHEN semester = '2' THEN 'Genap'
            ELSE semester
        END");
    }
};
