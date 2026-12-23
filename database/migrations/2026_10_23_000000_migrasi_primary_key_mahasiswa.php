<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Putuskan sementara FK agar primary key mahasiswa dapat diganti namanya.
        Schema::table('tagihan_mahasiswa', function (Blueprint $table) {
            $table->dropForeign(['mahasiswa_id']);
        });

        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->dropUnique('mahasiswa_nim_unique');
            $table->renameColumn('id', 'id_mhs');
            $table->string('nim')->nullable()->change();
        });

        Schema::table('tagihan_mahasiswa', function (Blueprint $table) {
            $table->foreign('mahasiswa_id')
                ->references('id_mhs')
                ->on('mahasiswa')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('tagihan_mahasiswa', function (Blueprint $table) {
            $table->dropForeign(['mahasiswa_id']);
        });

        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->renameColumn('id_mhs', 'id');
            $table->string('nim')->unique()->change();
        });

        Schema::table('tagihan_mahasiswa', function (Blueprint $table) {
            $table->foreign('mahasiswa_id')
                ->references('id')
                ->on('mahasiswa')
                ->onDelete('cascade');
        });
    }
};
