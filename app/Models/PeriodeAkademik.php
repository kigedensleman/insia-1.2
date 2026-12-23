<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PeriodeAkademik extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar Laravel tidak mencari 'periode_akademiks'
    protected $table = 'periode_akademik';

    protected $fillable = ['tahun_ajaran', 'semester', 'status'];
}