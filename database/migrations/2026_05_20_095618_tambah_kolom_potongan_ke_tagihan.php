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
        // Potongan nominal (misal: beasiswa 1jt)
        $table->decimal('potongan', 12, 2)->default(0)->after('kategori_tagihan_id');
        // Catatan alasan potongan
        $table->string('keterangan_potongan')->nullable()->after('potongan');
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
