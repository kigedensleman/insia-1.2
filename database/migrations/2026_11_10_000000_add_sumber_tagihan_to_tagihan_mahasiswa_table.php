<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tagihan_mahasiswa', function (Blueprint $table) {
            $table->string('sumber_tagihan', 20)->nullable()->index()->after('tagihan_ke');
        });
    }

    public function down(): void
    {
        Schema::table('tagihan_mahasiswa', function (Blueprint $table) {
            $table->dropIndex(['sumber_tagihan']);
            $table->dropColumn('sumber_tagihan');
        });
    }
};
