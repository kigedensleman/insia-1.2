<?php

namespace App\Livewire\Keuangan;

use App\Models\TagihanMahasiswa;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;
use Livewire\Component;

class SinkronisasiTagihan extends Component
{
    public ?array $ringkasan = null;

    public array $contohPerubahan = [];

    #[Locked]
    public bool $pratinjauSiap = false;

    public function pratinjau(): void
    {
        $this->ringkasan = $this->prosesPratinjau();
        $this->pratinjauSiap = true;
    }

    public function sinkronkan(): void
    {
        if (!$this->pratinjauSiap) {
            session()->flash('error', 'Buat pratinjau sebelum menjalankan sinkronisasi.');
            return;
        }

        $hasil = [
            'diperiksa' => 0,
            'diperbarui' => 0,
            'diarsipkan' => 0,
            'tetap' => 0,
            'konfigurasi_tidak_valid' => 0,
            'terlindungi' => $this->jumlahTerlindungi(),
        ];

        DB::transaction(function () use (&$hasil) {
            $this->tagihanUtuhQuery()
                ->with(['mahasiswa', 'kategori.angkatans'])
                ->orderBy('id')
                ->lockForUpdate()
                ->chunkById(100, function ($tagihanChunk) use (&$hasil) {
                    foreach ($tagihanChunk as $tagihan) {
                        $hasil['diperiksa']++;
                        $rencana = $this->rencanaUntuk($tagihan);

                        if ($rencana['aksi'] === 'arsipkan') {
                            $tagihan->alasan_penghapusan = $rencana['alasan'];
                            $tagihan->dihapus_oleh = auth()->id();
                            $tagihan->save();
                            $tagihan->delete();
                            $hasil['diarsipkan']++;
                            continue;
                        }

                        if ($rencana['aksi'] === 'lewati') {
                            $hasil['konfigurasi_tidak_valid']++;
                            continue;
                        }

                        if ($rencana['aksi'] === 'perbarui') {
                            $tagihan->total_nominal = $rencana['total_nominal'];
                            $tagihan->jumlah_semester = $rencana['jumlah_semester'];
                            $tagihan->semester_mulai = 1;
                            $tagihan->semester_selesai = $rencana['jumlah_semester'];
                            $tagihan->potongan = min(
                                (float) ($tagihan->potongan ?? 0),
                                $rencana['total_nominal']
                            );
                            $tagihan->hitungSisa();
                            $tagihan->save();
                            $hasil['diperbarui']++;
                            continue;
                        }

                        $hasil['tetap']++;
                    }
                });
        });

        $this->contohPerubahan = [];
        $this->ringkasan = $hasil;
        $this->pratinjauSiap = false;
        session()->flash('pesan', 'Sinkronisasi selesai. Tagihan yang tidak utuh tidak diubah.');
    }

    private function prosesPratinjau(): array
    {
        $ringkasan = [
            'diperiksa' => 0,
            'diperbarui' => 0,
            'diarsipkan' => 0,
            'tetap' => 0,
            'konfigurasi_tidak_valid' => 0,
            'terlindungi' => $this->jumlahTerlindungi(),
        ];
        $this->contohPerubahan = [];

        $this->tagihanUtuhQuery()
            ->with(['mahasiswa', 'kategori.angkatans'])
            ->orderBy('id')
            ->chunkById(100, function ($tagihanChunk) use (&$ringkasan) {
                foreach ($tagihanChunk as $tagihan) {
                    $ringkasan['diperiksa']++;
                    $rencana = $this->rencanaUntuk($tagihan);

                    if ($rencana['aksi'] === 'arsipkan') {
                        $ringkasan['diarsipkan']++;
                    } elseif ($rencana['aksi'] === 'perbarui') {
                        $ringkasan['diperbarui']++;
                    } elseif ($rencana['aksi'] === 'lewati') {
                        $ringkasan['konfigurasi_tidak_valid']++;
                    } else {
                        $ringkasan['tetap']++;
                    }

                    if (count($this->contohPerubahan) < 20 && $rencana['aksi'] !== 'tetap') {
                        $this->contohPerubahan[] = [
                            'mahasiswa' => $tagihan->mahasiswa?->nama_lengkap ?? 'Mahasiswa tidak ditemukan',
                            'nim' => $tagihan->mahasiswa?->nim ?? '-',
                            'kategori' => $tagihan->kategori?->nama_kategori ?? 'Kategori tidak ditemukan',
                            'aksi' => $rencana['aksi'],
                            'nominal_lama' => (float) $tagihan->total_nominal,
                            'nominal_baru' => $rencana['total_nominal'] ?? null,
                            'alasan' => $rencana['alasan'] ?? null,
                        ];
                    }
                }
            });

        return $ringkasan;
    }

    private function rencanaUntuk(TagihanMahasiswa $tagihan): array
    {
        $kategori = $tagihan->kategori;
        $mahasiswa = $tagihan->mahasiswa;

        if (!$kategori || !$mahasiswa) {
            return ['aksi' => 'lewati'];
        }

        $cakupanAngkatan = $kategori->angkatans->pluck('angkatan')
            ->map(fn($angkatan) => (int) $angkatan)
            ->all();
        if (!$cakupanAngkatan && $kategori->angkatan !== null) {
            $cakupanAngkatan = [(int) $kategori->angkatan];
        }

        if ($cakupanAngkatan && !in_array((int) $mahasiswa->angkatan, $cakupanAngkatan, true)) {
            return [
                'aksi' => 'arsipkan',
                'alasan' => sprintf(
                    'Sinkronisasi aturan kategori: angkatan mahasiswa %s tidak lagi termasuk cakupan kategori "%s".',
                    $mahasiswa->angkatan ?? '-',
                    $kategori->nama_kategori
                ),
            ];
        }

        $jumlahSatuan = match ($kategori->jenis_tagihan) {
            'per_semester' => (int) $kategori->jumlah_semester,
            'per_tahun' => (int) $kategori->jumlah_tahun,
            default => 1,
        };

        if ($jumlahSatuan < 1) {
            return ['aksi' => 'lewati'];
        }

        $jumlahSemester = $kategori->jenis_tagihan === 'per_tahun'
            ? $jumlahSatuan * 2
            : ($kategori->jenis_tagihan === 'per_semester' ? $jumlahSatuan : 1);
        $totalNominal = round((float) $kategori->nominal * $jumlahSatuan, 2);

        $berubah = round((float) $tagihan->total_nominal, 2) !== $totalNominal
            || (int) $tagihan->jumlah_semester !== $jumlahSemester
            || (int) $tagihan->semester_mulai !== 1
            || (int) $tagihan->semester_selesai !== $jumlahSemester;

        return [
            'aksi' => $berubah ? 'perbarui' : 'tetap',
            'total_nominal' => $totalNominal,
            'jumlah_semester' => $jumlahSemester,
        ];
    }

    private function tagihanUtuhQuery()
    {
        return TagihanMahasiswa::query()
            ->where('status', 'belum_bayar')
            ->where(function ($query) {
                $query->whereNull('total_dibayar')->orWhere('total_dibayar', '<=', 0);
            })
            ->whereNull('bukti_pembayaran')
            ->where(function ($query) {
                $query->whereNull('nominal_pengajuan')->orWhere('nominal_pengajuan', '<=', 0);
            })
            ->whereDoesntHave('pembayaran', fn($query) => $query->where('status', '!=', 'dibatalkan'));
    }

    private function jumlahTerlindungi(): int
    {
        return max(0, TagihanMahasiswa::count() - $this->tagihanUtuhQuery()->count());
    }

    public function render()
    {
        return view('livewire.keuangan.sinkronisasi-tagihan')->layout('layouts.app');
    }
}
