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
        $table->foreignId('kategori_kas_id')->nullable()->after('nominal')->constrained('kategori_kas');
        // Kita tidak hapus kolom 'kategori' lama dulu agar data lama tidak hilang, 
        // tapi ke depan kita gunakan kategori_kas_id.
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
