<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TagihanMahasiswa extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'tagihan_mahasiswa';

    // TAMBAHKAN 'tanggal_tagihan' di bawah ini
protected $fillable = [
    'mahasiswa_id', 
    'kategori_tagihan_id', 
    'total_nominal',
    'total_dibayar',
    'sisa_nominal',
    'jumlah_semester',
    'semester_mulai',
    'semester_selesai',
    'tagihan_ke',
    'periode_akademik_id', 
    'status', 
    'bukti_pembayaran', 
    'nominal_pengajuan',
    'tanggal_pengajuan',
    'tanggal_tagihan',
    'sumber_tagihan',
    'alasan_penghapusan',
    'dihapus_oleh',
    'potongan',             // Tambahkan ini
    'keterangan_potongan'   // Tambahkan ini
];

    protected $casts = [
        'total_nominal' => 'decimal:2',
        'total_dibayar' => 'decimal:2',
        'sisa_nominal' => 'decimal:2',
        'nominal_pengajuan' => 'decimal:2',
        'tanggal_tagihan' => 'datetime',
        'tanggal_pengajuan' => 'datetime',
    ];

    public function pembayaran()
    {
        return $this->hasMany(PembayaranTagihan::class, 'tagihan_mahasiswa_id');
    }

    public function getTotalHarusBayarAttribute(): float
    {
        $total = $this->total_nominal ?? $this->kategori?->nominal ?? 0;
        return max(0, (float) $total - (float) ($this->potongan ?? 0));
    }

    public function hitungSisa(): float
    {
        $sisa = max(0, $this->total_harus_bayar - (float) ($this->total_dibayar ?? 0));
        $this->sisa_nominal = $sisa;
        $this->status = $sisa <= 0 ? 'lunas' : ($this->total_dibayar > 0 ? 'sebagian' : 'belum_bayar');
        return $sisa;
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriTagihan::class, 'kategori_tagihan_id');
    }

    public function periode()
    {
        return $this->belongsTo(PeriodeAkademik::class, 'periode_akademik_id');
    }

    /**
     * Penjelasan yang tidak ambigu untuk laporan keuangan.
     * Tagihan global tetap satu kewajiban, tetapi cakupan semesternya terlihat.
     */
    public function getCakupanTagihanAttribute(): string
    {
        $jenis = $this->kategori?->jenis_tagihan;
        $mulai = (int) ($this->semester_mulai ?? 0);
        $selesai = (int) ($this->semester_selesai ?? 0);

        if ($jenis === 'per_semester' && $mulai > 0 && $selesai > 0) {
            $cakupan = $mulai === $selesai
                ? "Semester {$mulai}"
                : "Semester {$mulai}–{$selesai} ({$this->jumlah_semester} semester)";
        } elseif ($jenis === 'per_tahun') {
            $jumlahTahun = (int) ($this->kategori?->jumlah_tahun ?: ceil(((int) $this->jumlah_semester) / 2));
            $cakupan = $jumlahTahun === 1
                ? 'Tahun 1'
                : "Tahun 1–{$jumlahTahun} ({$jumlahTahun} tahun)";
        } elseif ($jenis === 'sekali') {
            $cakupan = 'Kewajiban satu kali';
        } elseif ($jenis === 'fleksibel') {
            $cakupan = 'Kewajiban fleksibel';
        } else {
            $cakupan = 'Kewajiban global';
        }

        if ($this->periode) {
            $cakupan .= " | {$this->periode->tahun_ajaran} - {$this->periode->semester}";
        } else {
            $cakupan .= ' | Tidak terikat satu periode kampus';
        }

        return $cakupan;
    }
}
