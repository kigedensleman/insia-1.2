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
    Schema::create('tagihan_mahasiswa', function (Blueprint $table) {
        $table->id();
        $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->onDelete('cascade');
        $table->foreignId('kategori_tagihan_id')->constrained('kategori_tagihan');
        $table->enum('status', ['lunas', 'belum_bayar'])->default('belum_bayar');
        $table->date('tanggal_tagihan');
        $table->date('jatuh_tempo')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tagihan_mahasiswas');
    }
};
