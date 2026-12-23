<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permintaan_pembatalan_pembayaran', function (Blueprint $table) {
            $table->string('jenis_penyelesaian', 40)->nullable()->after('cara_pemrosesan');
            $table->text('catatan_pemrosesan')->nullable()->after('jenis_penyelesaian');
            $table->date('tanggal_pengembalian')->nullable()->after('catatan_pemrosesan');
        });
    }

    public function down(): void
    {
        Schema::table('permintaan_pembatalan_pembayaran', function (Blueprint $table) {
            $table->dropColumn(['jenis_penyelesaian', 'catatan_pemrosesan', 'tanggal_pengembalian']);
        });
    }
};
