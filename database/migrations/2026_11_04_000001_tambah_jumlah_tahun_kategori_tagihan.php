<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kategori_tagihan', function (Blueprint $table) {
            $table->unsignedInteger('jumlah_tahun')->nullable()->after('jumlah_semester');
        });
    }

    public function down(): void
    {
        Schema::table('kategori_tagihan', function (Blueprint $table) {
            $table->dropColumn('jumlah_tahun');
        });
    }
};
