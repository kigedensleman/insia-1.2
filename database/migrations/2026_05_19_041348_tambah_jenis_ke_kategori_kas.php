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
    Schema::table('kategori_kas', function (Blueprint $table) {
        // Menambahkan kolom jenis untuk membedakan kategori
        $table->enum('jenis', ['masuk', 'keluar'])->after('nama_kategori')->default('keluar');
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
