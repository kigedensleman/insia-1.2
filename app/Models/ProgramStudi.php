<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProgramStudi extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar Laravel tidak mencari 'program_studis'
    protected $table = 'program_studi';

    protected $fillable = ['nama_prodi', 'kode_prodi'];

   public function mahasiswa()
{
    return $this->hasMany(Mahasiswa::class, 'program_studi_id');
}
}