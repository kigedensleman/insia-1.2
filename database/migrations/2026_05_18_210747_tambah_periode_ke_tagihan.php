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
    Schema::table('tagihan_mahasiswa', function (Blueprint $table) {
        $table->foreignId('periode_akademik_id')->nullable()->after('kategori_tagihan_id')->constrained('periode_akademik');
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
