<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kategori_tagihan', function (Blueprint $table) {
            $table->string('jenis_tagihan')->default('per_semester')->after('nominal');
            $table->unsignedInteger('jumlah_semester')->nullable()->after('jenis_tagihan');
        });

        Schema::table('tagihan_mahasiswa', function (Blueprint $table) {
            $table->decimal('total_nominal', 15, 2)->nullable()->after('kategori_tagihan_id');
            $table->decimal('total_dibayar', 15, 2)->default(0)->after('total_nominal');
            $table->decimal('sisa_nominal', 15, 2)->nullable()->after('total_dibayar');
            $table->unsignedInteger('jumlah_semester')->nullable()->after('sisa_nominal');
            $table->unsignedInteger('semester_mulai')->nullable()->after('jumlah_semester');
            $table->unsignedInteger('semester_selesai')->nullable()->after('semester_mulai');
            $table->unsignedInteger('tagihan_ke')->nullable()->after('semester_selesai');
            $table->string('status')->default('belum_bayar')->change();
        });

        // Inisialisasi data lama sebagai kewajiban satu periode.
        $kategori = DB::table('kategori_tagihan')->pluck('nominal', 'id');
        foreach (DB::table('tagihan_mahasiswa')->get() as $tagihan) {
            $nominal = (float) ($kategori[$tagihan->kategori_tagihan_id] ?? 0);
            $potongan = (float) ($tagihan->potongan ?? 0);
            $total = max(0, $nominal);
            $dibayar = $tagihan->status === 'lunas' ? max(0, $total - $potongan) : 0;

            DB::table('tagihan_mahasiswa')->where('id', $tagihan->id)->update([
                'total_nominal' => $total,
                'total_dibayar' => $dibayar,
                'sisa_nominal' => max(0, $total - $potongan - $dibayar),
                'jumlah_semester' => 1,
            ]);
        }

        Schema::create('pembayaran_tagihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tagihan_mahasiswa_id')->constrained('tagihan_mahasiswa')->onDelete('cascade');
            $table->decimal('nominal', 15, 2);
            $table->dateTime('tanggal_bayar');
            $table->string('metode')->default('kasir');
            $table->string('keterangan')->nullable();
            $table->foreignId('kas_umum_id')->nullable()->constrained('kas_umum')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran_tagihan');

        DB::table('tagihan_mahasiswa')->where('status', 'sebagian')->update(['status' => 'belum_bayar']);

        Schema::table('tagihan_mahasiswa', function (Blueprint $table) {
            $table->enum('status', ['lunas', 'belum_bayar'])->default('belum_bayar')->change();
            $table->dropColumn([
                'total_nominal', 'total_dibayar', 'sisa_nominal',
                'jumlah_semester', 'semester_mulai', 'semester_selesai', 'tagihan_ke',
            ]);
        });

        Schema::table('kategori_tagihan', function (Blueprint $table) {
            $table->dropColumn(['jenis_tagihan', 'jumlah_semester']);
        });
    }
};
