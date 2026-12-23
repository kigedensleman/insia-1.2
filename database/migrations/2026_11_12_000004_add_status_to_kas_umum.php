<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kas_umum', function (Blueprint $table) {
            $table->string('status', 20)->default('tercatat')->index()->after('jenis');
        });
    }

    public function down(): void
    {
        Schema::table('kas_umum', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn('status');
        });
    }
};
