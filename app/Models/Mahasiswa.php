<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'id_mhs';
    protected $fillable = ['user_id', 'program_studi_id', 'nim', 'nama_lengkap', 'angkatan', 'status', 'alasan_mutasi'];

    // Relasi ke Prodi (Penting untuk laporan per prodi)
    public function prodi()
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    // Relasi ke User (Penting untuk login)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Tagihan (Penting untuk cek tunggakan)
    public function tagihan()
    {
        return $this->hasMany(TagihanMahasiswa::class, 'mahasiswa_id');
    }

    // Fungsi bantu cek tunggakan
    public function punyaTunggakan()
    {
        return $this->tagihan()->whereIn('status', ['belum_bayar', 'sebagian'])->exists();
    }
}
