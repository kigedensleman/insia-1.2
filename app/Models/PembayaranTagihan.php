<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranTagihan extends Model
{
    protected $table = 'pembayaran_tagihan';

    protected $fillable = [
        'tagihan_mahasiswa_id',
        'nominal',
        'tanggal_bayar',
        'metode',
        'keterangan',
        'bukti_pembayaran',
        'kas_umum_id',
        'transaction_group_id',
        'status',
        'permintaan_pembatalan_id',
        'dicatat_oleh',
    ];

    protected $casts = [
        'tanggal_bayar' => 'datetime',
        'nominal' => 'decimal:2',
    ];

    public function tagihan()
    {
        // Riwayat pembayaran tetap harus menampilkan tagihan yang sudah diarsipkan.
        return $this->belongsTo(TagihanMahasiswa::class, 'tagihan_mahasiswa_id')->withTrashed();
    }

    public function kas()
    {
        return $this->belongsTo(KasUmum::class, 'kas_umum_id');
    }

    public function permintaanPembatalan()
    {
        return $this->belongsTo(PermintaanPembatalanPembayaran::class, 'permintaan_pembatalan_id');
    }

    public function pencatat()
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }
}
