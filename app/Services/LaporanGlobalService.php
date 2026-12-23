<?php

namespace App\Services;

use App\Models\KasUmum;
use App\Models\PembayaranTagihan;
use App\Models\TagihanMahasiswa;

class LaporanGlobalService
{
    public function tagihan(array $filters, bool $withRelations = true)
    {
        $query = TagihanMahasiswa::query();

        if ($withRelations) {
            $query->with([
                'mahasiswa.prodi', 'kategori', 'periode',
                'pembayaran' => fn ($payments) => $payments->where('status', '!=', 'dibatalkan'),
            ]);
        }

        return $this->applyTagihanFilters($query, $filters);
    }

    public function pembayaran(array $filters)
    {
        return $this->applyPaymentDateFilters(
            PembayaranTagihan::with(['tagihan.mahasiswa.prodi', 'tagihan.kategori', 'tagihan.periode']),
            $filters
        )->where('status', '!=', 'dibatalkan')
            ->whereHas('tagihan', fn($q) => $this->applyTagihanFilters($q, $filters));
    }

    public function kas(array $filters)
    {
        return KasUmum::with('kategori_relasi')
            ->when(($filters['tanggal_mulai'] ?? null), fn($q, $date) => $q->whereDate('tanggal', '>=', $date))
            ->when(($filters['tanggal_selesai'] ?? null), fn($q, $date) => $q->whereDate('tanggal', '<=', $date))
            ->when(($filters['jenis_kas'] ?? 'semua') !== 'semua', fn($q) => $q->where('jenis', $filters['jenis_kas']))
            ->when(($filters['sumber_kas'] ?? 'semua') === 'manual', fn($q) => $q->whereNull('tagihan_mahasiswa_id'))
            ->when(($filters['sumber_kas'] ?? 'semua') === 'pembayaran_mahasiswa', fn($q) => $q->whereNotNull('tagihan_mahasiswa_id'))
            ->when(($filters['cari'] ?? ''), function ($q, $search) {
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('keterangan', 'like', "%{$search}%")
                        ->orWhereHas('kategori_relasi', fn($kategori) => $kategori->where('nama_kategori', 'like', "%{$search}%"));
                });
            });
    }

    public function applyTagihanFilters($query, array $filters)
    {
        return $query
            ->when(($filters['periode_id'] ?? 'semua') !== 'semua', fn($q) => $q->where('periode_akademik_id', $filters['periode_id']))
            ->when(($filters['angkatan'] ?? 'semua') !== 'semua', fn($q) => $q->whereHas('mahasiswa', fn($mhs) => $mhs->where('angkatan', $filters['angkatan'])))
            ->when(($filters['program_studi_id'] ?? 'semua') !== 'semua', fn($q) => $q->whereHas('mahasiswa', fn($mhs) => $mhs->where('program_studi_id', $filters['program_studi_id'])))
            ->when(($filters['status_tagihan'] ?? 'semua') !== 'semua', fn($q) => $q->where('status', $filters['status_tagihan']))
            ->when(($filters['cari'] ?? ''), fn($q, $search) => $q->whereHas('mahasiswa', fn($mhs) =>
                $mhs->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%")
            ))
            ->when(($filters['tanggal_mulai'] ?? null), fn($q, $date) => $q->whereDate('tanggal_tagihan', '>=', $date))
            ->when(($filters['tanggal_selesai'] ?? null), fn($q, $date) => $q->whereDate('tanggal_tagihan', '<=', $date));
    }

    private function applyPaymentDateFilters($query, array $filters)
    {
        return $query
            ->when(($filters['tanggal_mulai'] ?? null), fn($q, $date) => $q->whereDate('tanggal_bayar', '>=', $date))
            ->when(($filters['tanggal_selesai'] ?? null), fn($q, $date) => $q->whereDate('tanggal_bayar', '<=', $date));
    }

    public function summary(array $filters): array
    {
        $tagihan = $this->tagihan($filters)->get();
        $pembayaran = $this->pembayaran($filters)->get();
        $kasMasuk = $this->kas($filters)->where('status', 'tercatat')->where('jenis', 'masuk')->sum('nominal');
        $kasKeluar = $this->kas($filters)->where('status', 'tercatat')->where('jenis', 'keluar')->sum('nominal');

        return [
            'jumlah_tagihan' => $tagihan->count(),
            'total_kewajiban' => $tagihan->sum(fn($item) => $item->total_harus_bayar),
            'total_dibayar' => $tagihan->sum(fn($item) => (float) ($item->total_dibayar ?? 0)),
            'total_tunggakan' => $tagihan->sum(fn($item) => max(0, (float) $item->total_harus_bayar - (float) ($item->total_dibayar ?? 0))),
            'jumlah_pembayaran' => $pembayaran->count(),
            'total_transaksi_pembayaran' => $pembayaran->sum('nominal'),
            'kas_masuk' => $kasMasuk,
            'kas_keluar' => $kasKeluar,
            'saldo_kas' => $kasMasuk - $kasKeluar,
        ];
    }
}
