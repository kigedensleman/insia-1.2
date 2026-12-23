<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tagihan_mahasiswa', function (Blueprint $table) {
            $table->decimal('nominal_pengajuan', 15, 2)->nullable()->after('bukti_pembayaran');
            $table->dateTime('tanggal_pengajuan')->nullable()->after('nominal_pengajuan');
        });

        Schema::table('pembayaran_tagihan', function (Blueprint $table) {
            $table->string('bukti_pembayaran')->nullable()->after('keterangan');
        });
    }

    public function down(): void
    {
        Schema::table('pembayaran_tagihan', function (Blueprint $table) {
            $table->dropColumn('bukti_pembayaran');
        });

        Schema::table('tagihan_mahasiswa', function (Blueprint $table) {
            $table->dropColumn(['nominal_pengajuan', 'tanggal_pengajuan']);
        });
    }
};
