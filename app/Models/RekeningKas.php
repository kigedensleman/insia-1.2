<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekeningKas extends Model
{
    protected $table = 'rekening_kas';

    protected $fillable = ['user_id', 'kode', 'nama', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transaksi()
    {
        return $this->hasMany(KasUmum::class, 'rekening_kas_id');
    }

    public function getSaldoAttribute(): float
    {
        $masuk = (float) $this->transaksi()->where('status', 'tercatat')->where('jenis', 'masuk')->sum('nominal');
        $keluar = (float) $this->transaksi()->where('status', 'tercatat')->where('jenis', 'keluar')->sum('nominal');

        return $masuk - $keluar;
    }

    public function getSaldoMenungguKeluarAttribute(): float
    {
        return (float) $this->pemindahbukuanKeluar()
            ->where('status', 'menunggu')
            ->sum('nominal');
    }

    public function getSaldoTersediaAttribute(): float
    {
        return (float) $this->saldo - (float) $this->saldo_menunggu_keluar;
    }

    public function pemindahbukuanKeluar()
    {
        return $this->hasMany(Pemindahbukuan::class, 'rekening_asal_id');
    }

    public function pemindahbukuanMasuk()
    {
        return $this->hasMany(Pemindahbukuan::class, 'rekening_tujuan_id');
    }

    public static function untukUser(User $user): ?self
    {
        return self::where('user_id', $user->id)->first();
    }

    public static function pastikanUntukUser(User $user): ?self
    {
        if (!in_array($user->peran, ['superadmin', 'admin', 'keuangan', 'kasir'], true)) {
            return null;
        }

        $rekening = self::where('user_id', $user->id)->first();
        if ($rekening) {
            if (!$rekening->aktif) {
                $rekening->update(['aktif' => true]);
            }
            return $rekening;
        }

        $nomor = ((int) (self::max('id') ?? 0)) + 1;

        return self::create([
            'user_id' => $user->id,
            'kode' => 'RK-' . str_pad((string) $nomor, 4, '0', STR_PAD_LEFT),
            'nama' => 'Rekening Kas ' . $user->name,
            'aktif' => true,
        ]);
    }
}
