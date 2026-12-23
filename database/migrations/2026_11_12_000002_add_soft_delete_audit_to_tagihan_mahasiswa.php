<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tagihan_mahasiswa', function (Blueprint $table) {
            $table->softDeletes();
            $table->text('alasan_penghapusan')->nullable();
            $table->foreignId('dihapus_oleh')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tagihan_mahasiswa', function (Blueprint $table) {
            $table->dropConstrainedForeignId('dihapus_oleh');
            $table->dropSoftDeletes();
            $table->dropColumn('alasan_penghapusan');
        });
    }
};
