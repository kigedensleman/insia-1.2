<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanPerubahanBku extends Model
{
    protected $table = 'permintaan_perubahan_bku';

    protected $fillable = [
        'kas_umum_id',
        'jenis_perubahan',
        'data_sebelum',
        'data_sesudah',
        'alasan',
        'status',
        'diajukan_oleh',
        'diputuskan_oleh',
        'diputuskan_pada',
        'catatan_superadmin',
    ];

    protected $casts = [
        'data_sebelum' => 'array',
        'data_sesudah' => 'array',
        'diputuskan_pada' => 'datetime',
    ];

    public function kas()
    {
        return $this->belongsTo(KasUmum::class, 'kas_umum_id');
    }

    public function pengaju()
    {
        return $this->belongsTo(User::class, 'diajukan_oleh');
    }

    public function pemutus()
    {
        return $this->belongsTo(User::class, 'diputuskan_oleh');
    }
}
