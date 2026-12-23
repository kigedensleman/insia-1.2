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
    Schema::create('periode_akademik', function (Blueprint $table) {
        $table->id();
        $table->string('tahun_ajaran'); // Contoh: 2024/2025
        $table->enum('semester', ['Ganjil', 'Genap']);
        $table->boolean('status')->default(false); // True jika semester ini yang sedang berjalan
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periode_akademiks');
    }
};
