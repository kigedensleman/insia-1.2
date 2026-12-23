<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriKas extends Model
{
    use HasFactory;

    // Mengunci nama tabel agar tetap menggunakan bahasa Indonesia
    protected $table = 'kategori_kas';

    // Kolom yang diizinkan untuk diisi secara massal
    protected $fillable = ['nama_kategori', 'jenis'];

    /**
     * Relasi ke tabel Kas Umum.
     * Satu kategori bisa dimiliki oleh banyak data transaksi Kas Umum.
     */
    public function daftar_kas()
    {
        return $this->hasMany(KasUmum::class, 'kategori_kas_id');
    }
}