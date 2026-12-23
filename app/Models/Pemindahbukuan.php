<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemindahbukuan extends Model
{
    protected $table = 'pemindahbukuan';

    protected $fillable = [
        'rekening_asal_id',
        'rekening_tujuan_id',
        'nominal',
        'tanggal',
        'keterangan',
        'dicatat_oleh',
        'status',
        'disetujui_pada',
        'disetujui_oleh',
        'ditolak_pada',
        'ditolak_oleh',
        'catatan_persetujuan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'decimal:2',
        'disetujui_pada' => 'datetime',
        'ditolak_pada' => 'datetime',
    ];

    public function rekeningAsal()
    {
        return $this->belongsTo(RekeningKas::class, 'rekening_asal_id');
    }

    public function rekeningTujuan()
    {
        return $this->belongsTo(RekeningKas::class, 'rekening_tujuan_id');
    }

    public function pencatat()
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    public function penyetuju()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    public function penolak()
    {
        return $this->belongsTo(User::class, 'ditolak_oleh');
    }
}
