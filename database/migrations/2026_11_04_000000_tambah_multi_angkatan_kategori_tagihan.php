<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_tagihan_angkatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_tagihan_id')->constrained('kategori_tagihan')->cascadeOnDelete();
            $table->integer('angkatan');
            $table->unique(['kategori_tagihan_id', 'angkatan']);
        });

        DB::table('kategori_tagihan')
            ->whereNotNull('angkatan')
            ->orderBy('id')
            ->each(function ($kategori) {
                DB::table('kategori_tagihan_angkatan')->insert([
                    'kategori_tagihan_id' => $kategori->id,
                    'angkatan' => $kategori->angkatan,
                ]);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori_tagihan_angkatan');
    }
};
