<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriTagihanAngkatan extends Model
{
    protected $table = 'kategori_tagihan_angkatan';
    public $timestamps = false;
    protected $fillable = ['kategori_tagihan_id', 'angkatan'];
}
