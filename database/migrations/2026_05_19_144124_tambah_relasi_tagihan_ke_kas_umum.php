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
    Schema::table('kas_umum', function (Blueprint $table) {
        // Relasi ke tagihan mahasiswa (opsional/nullable)
        $table->foreignId('tagihan_mahasiswa_id')->nullable()->constrained('tagihan_mahasiswa')->onDelete('set null');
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
