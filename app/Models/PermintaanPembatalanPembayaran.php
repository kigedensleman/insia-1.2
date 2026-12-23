<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanPembatalanPembayaran extends Model
{
    protected $table = 'permintaan_pembatalan_pembayaran';

    protected $fillable = [
        'transaction_group_id',
        'alasan',
        'diajukan_oleh',
        'diajukan_pada',
        'status',
        'cara_pemrosesan',
        'jenis_penyelesaian',
        'catatan_pemrosesan',
        'tanggal_pengembalian',
        'diputuskan_oleh',
        'diputuskan_pada',
        'catatan_penolakan',
    ];

    protected $casts = [
        'diajukan_pada' => 'datetime',
        'diputuskan_pada' => 'datetime',
        'tanggal_pengembalian' => 'date',
    ];

    public function pembayaran()
    {
        return $this->hasMany(PembayaranTagihan::class, 'permintaan_pembatalan_id');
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
