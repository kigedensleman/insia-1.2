<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permintaan_perubahan_bku', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kas_umum_id')->nullable()->constrained('kas_umum')->nullOnDelete();
            $table->string('jenis_perubahan', 20); // edit atau hapus
            $table->json('data_sebelum')->nullable();
            $table->json('data_sesudah')->nullable();
            $table->text('alasan');
            $table->string('status', 20)->default('menunggu')->index();
            $table->foreignId('diajukan_oleh')->constrained('users')->restrictOnDelete();
            $table->foreignId('diputuskan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diputuskan_pada')->nullable();
            $table->text('catatan_superadmin')->nullable();
            $table->timestamps();
        });

        Schema::table('kas_umum', function (Blueprint $table) {
            $table->timestamp('diedit_pada')->nullable()->after('status');
            $table->timestamp('dihapus_pada')->nullable()->after('diedit_pada');
        });
    }

    public function down(): void
    {
        Schema::table('kas_umum', function (Blueprint $table) {
            $table->dropColumn(['diedit_pada', 'dihapus_pada']);
        });

        Schema::dropIfExists('permintaan_perubahan_bku');
    }
};
