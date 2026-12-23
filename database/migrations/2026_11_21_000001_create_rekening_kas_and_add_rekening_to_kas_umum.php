<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekening_kas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('kode', 30)->unique();
            $table->string('nama');
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('pemindahbukuan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rekening_asal_id')->constrained('rekening_kas')->restrictOnDelete();
            $table->foreignId('rekening_tujuan_id')->constrained('rekening_kas')->restrictOnDelete();
            $table->decimal('nominal', 15, 2);
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            $table->foreignId('dicatat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::table('kas_umum', function (Blueprint $table) {
            $table->foreignId('rekening_kas_id')->nullable()->after('kategori_kas_id')->constrained('rekening_kas')->nullOnDelete();
            $table->foreignId('dicatat_oleh')->nullable()->after('rekening_kas_id')->constrained('users')->nullOnDelete();
        });

        $roles = ['superadmin', 'admin', 'keuangan', 'kasir'];
        $users = DB::table('users')->whereIn('peran', $roles)->orderBy('id')->get();
        $number = 1;

        foreach ($users as $user) {
            $kode = 'RK-' . str_pad((string) $number++, 4, '0', STR_PAD_LEFT);
            $rekeningId = DB::table('rekening_kas')->insertGetId([
                'user_id' => $user->id,
                'kode' => $kode,
                'nama' => 'Rekening Kas ' . $user->name,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('kas_umum')
                ->join('pembayaran_tagihan', 'pembayaran_tagihan.kas_umum_id', '=', 'kas_umum.id')
                ->where('pembayaran_tagihan.dicatat_oleh', $user->id)
                ->update([
                    'kas_umum.rekening_kas_id' => $rekeningId,
                    'kas_umum.dicatat_oleh' => $user->id,
                ]);
        }

        DB::table('kas_umum')
            ->whereNull('dicatat_oleh')
            ->update(['dicatat_oleh' => DB::raw('NULL')]);
    }

    public function down(): void
    {
        Schema::table('kas_umum', function (Blueprint $table) {
            $table->dropConstrainedForeignId('dicatat_oleh');
            $table->dropConstrainedForeignId('rekening_kas_id');
        });

        Schema::dropIfExists('pemindahbukuan');
        Schema::dropIfExists('rekening_kas');
    }
};