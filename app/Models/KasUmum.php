<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KasUmum extends Model
{
protected $table = 'kas_umum';
protected $fillable = ['tanggal', 'keterangan', 'jenis', 'status', 'nominal', 'kategori', 'kategori_kas_id', 'rekening_kas_id', 'dicatat_oleh', 'tagihan_mahasiswa_id', 'permintaan_pembatalan_id', 'diedit_pada', 'dihapus_pada'];

protected $casts = [
    'tanggal' => 'date',
    'nominal' => 'decimal:2',
];

public function kategori_relasi()
{
    return $this->belongsTo(KategoriKas::class, 'kategori_kas_id');
}

public function tagihan()
{
    return $this->belongsTo(TagihanMahasiswa::class, 'tagihan_mahasiswa_id')->withTrashed();
}

public function permintaanPembatalan()
{
    return $this->belongsTo(\App\Models\PermintaanPembatalanPembayaran::class, 'permintaan_pembatalan_id');
}

public function rekeningKas()
{
    return $this->belongsTo(RekeningKas::class, 'rekening_kas_id');
}

public function pencatat()
{
    return $this->belongsTo(User::class, 'dicatat_oleh');
}

public function getSumberTransaksiAttribute(): string
{
    return $this->tagihan_mahasiswa_id
        ? 'Pembayaran Mahasiswa'
        : 'Manual Kas Umum';
}
}



