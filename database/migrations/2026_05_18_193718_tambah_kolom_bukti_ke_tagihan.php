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
        $table->string('bukti_pembayaran')->nullable()->after('status');
        $table->timestamp('tanggal_konfirmasi')->nullable()->after('bukti_pembayaran');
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
