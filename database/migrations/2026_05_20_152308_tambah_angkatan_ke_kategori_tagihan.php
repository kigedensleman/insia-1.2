<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('kategori_tagihan', function (Blueprint $table) {
        // Kolom angkatan dibuat NULLABLE agar jika kosong, artinya berlaku untuk SEMUA angkatan
        $table->integer('angkatan')->nullable()->after('nama_kategori');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
