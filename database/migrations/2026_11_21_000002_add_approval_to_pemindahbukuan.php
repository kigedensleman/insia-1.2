<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemindahbukuan', function (Blueprint $table) {
            $table->string('status', 20)->default('menunggu')->index()->after('keterangan');
            $table->timestamp('disetujui_pada')->nullable()->after('status');
            $table->foreignId('disetujui_oleh')->nullable()->after('disetujui_pada')->constrained('users')->nullOnDelete();
            $table->timestamp('ditolak_pada')->nullable()->after('disetujui_oleh');
            $table->foreignId('ditolak_oleh')->nullable()->after('ditolak_pada')->constrained('users')->nullOnDelete();
            $table->text('catatan_persetujuan')->nullable()->after('ditolak_oleh');
        });

        DB::table('pemindahbukuan')->update([
            'status' => 'disetujui',
            'disetujui_pada' => DB::raw('COALESCE(updated_at, created_at)'),
        ]);
    }

    public function down(): void
    {
        Schema::table('pemindahbukuan', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ditolak_oleh');
            $table->dropConstrainedForeignId('disetujui_oleh');
            $table->dropIndex(['status']);
            $table->dropColumn([
                'status',
                'disetujui_pada',
                'ditolak_pada',
                'catatan_persetujuan',
            ]);
        });
    }
};
