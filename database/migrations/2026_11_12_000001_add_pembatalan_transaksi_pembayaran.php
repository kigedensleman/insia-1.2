<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembayaran_tagihan', function (Blueprint $table) {
            $table->uuid('transaction_group_id')->nullable()->index()->after('id');
            $table->foreignId('dicatat_oleh')->nullable()->after('kas_umum_id')->constrained('users')->nullOnDelete();
            $table->string('status')->default('tercatat')->index()->after('nominal');
        });

        Schema::create('permintaan_pembatalan_pembayaran', function (Blueprint $table) {
            $table->id();
            $table->uuid('transaction_group_id')->index();
            $table->text('alasan');
            $table->foreignId('diajukan_oleh')->constrained('users')->restrictOnDelete();
            $table->timestamp('diajukan_pada');
            $table->string('status')->default('menunggu')->index();
            $table->string('cara_pemrosesan', 30)->default('persetujuan');
            $table->foreignId('diputuskan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diputuskan_pada')->nullable();
            $table->text('catatan_penolakan')->nullable();
            $table->timestamps();
        });

        Schema::table('kas_umum', function (Blueprint $table) {
            $table->foreignId('permintaan_pembatalan_id')
                ->nullable()
                ->constrained('permintaan_pembatalan_pembayaran')
                ->nullOnDelete();
        });

        Schema::table('pembayaran_tagihan', function (Blueprint $table) {
            $table->foreignId('permintaan_pembatalan_id')
                ->nullable()
                ->constrained('permintaan_pembatalan_pembayaran')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pembayaran_tagihan', function (Blueprint $table) {
            $table->dropConstrainedForeignId('permintaan_pembatalan_id');
            $table->dropConstrainedForeignId('dicatat_oleh');
            $table->dropIndex(['transaction_group_id']);
            $table->dropIndex(['status']);
            $table->dropColumn(['transaction_group_id', 'status']);
        });

        Schema::table('kas_umum', function (Blueprint $table) {
            $table->dropConstrainedForeignId('permintaan_pembatalan_id');
        });

        Schema::dropIfExists('permintaan_pembatalan_pembayaran');
    }
};
