<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriTagihan extends Model
{
 protected $table = 'kategori_tagihan';
protected $fillable = ['nama_kategori', 'nominal', 'jenis_tagihan', 'jumlah_semester', 'jumlah_tahun', 'angkatan'];

 public function angkatans()
 {
     return $this->hasMany(KategoriTagihanAngkatan::class, 'kategori_tagihan_id');
 }
}
