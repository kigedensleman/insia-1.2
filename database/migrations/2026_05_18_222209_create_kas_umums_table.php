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
    Schema::create('kas_umum', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal');
        $table->string('keterangan'); // Contoh: Bayar Listrik Bulanan
        $table->enum('jenis', ['masuk', 'keluar']); 
        $table->decimal('nominal', 15, 2);
        $table->string('kategori'); // Contoh: Operasional, Sarpras, Gaji, Hibah
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kas_umums');
    }
};
