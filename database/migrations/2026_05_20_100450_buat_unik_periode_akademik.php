<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::table('periode_akademik', function (Blueprint $table) {
        // Membuat kombinasi tahun_ajaran dan semester menjadi unik
        $table->unique(['tahun_ajaran', 'semester'], 'unique_periode');
    });
}

public function down()
{
    Schema::table('periode_akademik', function (Blueprint $table) {
        $table->dropUnique('unique_periode');
    });
}

};
