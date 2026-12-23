<?php

namespace App\Livewire\Keuangan;

use App\Models\KategoriKas;
use App\Models\KasUmum;
use App\Models\Mahasiswa;
use App\Models\PembayaranTagihan;
use App\Models\TagihanMahasiswa;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Livewire\Component;

class Kasir extends Component
{
    public string $cari_mahasiswa = '';
    public ?int $mahasiswa_id = null;
    public array $tagihan_ids = [];
    public $nominal_bayar = null;
    public string $metode = 'tunai';
    public string $keterangan = '';
    public string $tanggal_bayar = '';
    public ?int $id_transaksi_pembatalan = null;
    public string $alasan_pembatalan = '';

    public function mount(): void
    {
        $this->tanggal_bayar = now()->toDateString();
    }

    public function pilihMahasiswa(int $id): void
    {
        $mahasiswa = Mahasiswa::with('prodi')->findOrFail($id);
        $this->mahasiswa_id = $mahasiswa->id_mhs;
        $this->cari_mahasiswa = $mahasiswa->nama_lengkap;
        $this->tagihan_ids = [];
        $this->nominal_bayar = null;
    }

    public function gantiMahasiswa(): void
    {
        $this->mahasiswa_id = null;
        $this->tagihan_ids = [];
        $this->nominal_bayar = null;
        $this->cari_mahasiswa = '';
    }

    public function toggleTagihan(int $id): void
    {
        $tagihan = TagihanMahasiswa::whereKey($id)
            ->where('mahasiswa_id', $this->mahasiswa_id)
            ->whereIn('status', ['belum_bayar', 'sebagian'])
            ->firstOrFail();

        if (in_array($tagihan->id, $this->tagihan_ids, true)) {
            $this->tagihan_ids = array_values(array_diff($this->tagihan_ids, [$tagihan->id]));
        } else {
            $this->tagihan_ids[] = $tagihan->id;
        }

        $this->nominal_bayar = TagihanMahasiswa::whereIn('id', $this->tagihan_ids)->sum('sisa_nominal');
        $this->resetErrorBag('nominal_bayar');
        $this->resetErrorBag('tagihan_ids');
    }

    public function bayar(string $aksi = 'simpan')
    {
        $this->validate([
            'mahasiswa_id' => 'required|exists:mahasiswa,id_mhs',
            'tagihan_ids' => 'required|array|min:1',
            'tagihan_ids.*' => 'integer|distinct',
            'nominal_bayar' => 'required|numeric|min:1',
            'metode' => 'required|in:tunai,transfer,qris,debit',
            'keterangan' => 'nullable|string|max:255',
            'tanggal_bayar' => 'required|date',
        ]);

        $nominal = (float) $this->nominal_bayar;
        $pembayaranIds = [];
        $transactionGroupId = (string) Str::uuid();
        $tanggalPembayaran = Carbon::parse($this->tanggal_bayar)->setTimeFrom(now());

        try {
            DB::transaction(function () use ($nominal, $tanggalPembayaran, $transactionGroupId, &$pembayaranIds) {
            $tagihanTerpilih = TagihanMahasiswa::with(['mahasiswa', 'kategori'])
                ->whereIn('id', $this->tagihan_ids)
                ->where('mahasiswa_id', $this->mahasiswa_id)
                ->whereIn('status', ['belum_bayar', 'sebagian'])
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($tagihanTerpilih->count() !== count(array_unique($this->tagihan_ids))) {
                throw new \RuntimeException('Salah satu tagihan sudah tidak tersedia. Muat ulang daftar lalu pilih kembali.');
            }

            $totalSisa = $tagihanTerpilih->sum(fn ($item) => (float) $item->sisa_nominal);
            if ($nominal > $totalSisa) {
                throw new \RuntimeException('Nominal pembayaran melebihi total sisa tagihan yang dipilih.');
            }

            $kategoriKas = KategoriKas::firstOrCreate(
                ['nama_kategori' => 'Pendapatan Mahasiswa'],
                ['jenis' => 'masuk']
            );

            $sisaAlokasi = $nominal;
            foreach ($this->tagihan_ids as $tagihanId) {
                if ($sisaAlokasi <= 0) {
                    break;
                }

                $tagihan = $tagihanTerpilih->get($tagihanId);
                $nominalTagihan = min($sisaAlokasi, (float) $tagihan->sisa_nominal);
                if ($nominalTagihan <= 0) {
                    continue;
                }

                $pembayaran = PembayaranTagihan::create([
                    'transaction_group_id' => $transactionGroupId,
                    'dicatat_oleh' => auth()->id(),
                    'tagihan_mahasiswa_id' => $tagihan->id,
                    'nominal' => $nominalTagihan,
                    'tanggal_bayar' => $tanggalPembayaran,
                    'metode' => $this->metode,
                    'keterangan' => $this->keterangan ?: 'Pembayaran langsung melalui kasir',
                ]);

                $rekeningKas = \App\Models\RekeningKas::pastikanUntukUser(auth()->user());

                $kas = KasUmum::create([
                    'tanggal' => $this->tanggal_bayar,
                    'jenis' => 'masuk',
                    'keterangan' => 'Pembayaran kasir - ' . $tagihan->kategori?->nama_kategori . ' - ' . $tagihan->mahasiswa?->nama_lengkap,
                    'nominal' => $nominalTagihan,
                    'kategori_kas_id' => $kategoriKas->id,
                    'tagihan_mahasiswa_id' => $tagihan->id,
                    'rekening_kas_id' => $rekeningKas?->id,
                    'dicatat_oleh' => auth()->id(),
                ]);

                $pembayaran->update(['kas_umum_id' => $kas->id]);
                $tagihan->total_dibayar = (float) $tagihan->total_dibayar + $nominalTagihan;
                $tagihan->hitungSisa();
                $tagihan->save();
                $pembayaranIds[] = $pembayaran->id;
                $sisaAlokasi -= $nominalTagihan;
            }
            });
        } catch (\RuntimeException $exception) {
            $this->addError('nominal_bayar', $exception->getMessage());
            return;
        }

        $jumlahTagihanDibayar = count($pembayaranIds);
        $this->tagihan_ids = [];
        $this->nominal_bayar = null;
        $this->keterangan = '';

        if ($aksi === 'cetak' && $jumlahTagihanDibayar === 1) {
            return redirect()->route('keuangan.pembayaran.cetak', $pembayaranIds[0]);
        }

        session()->flash('pesan', "Pembayaran berhasil dicatat untuk {$jumlahTagihanDibayar} tagihan.");
    }

    public function mulaiAjukanPembatalan(int $pembayaranId): void
    {
        $pembayaran = PembayaranTagihan::findOrFail($pembayaranId);
        if ($pembayaran->status !== 'tercatat') {
            return;
        }

        $this->id_transaksi_pembatalan = $pembayaranId;
        $this->alasan_pembatalan = '';
    }

    public function batalAjukanPembatalan(): void
    {
        $this->id_transaksi_pembatalan = null;
        $this->alasan_pembatalan = '';
        $this->resetErrorBag('alasan_pembatalan');
    }

    public function ajukanPembatalan(int $pembayaranId): void
    {
        abort_unless(in_array(auth()->user()?->peran, ['kasir', 'admin', 'keuangan'], true), 403);
        $this->validate(['alasan_pembatalan' => 'required|string|min:8|max:1000']);

        try {
            app(\App\Services\PembatalanPembayaranService::class)->ajukan(
                $pembayaranId,
                (int) auth()->id(),
                $this->alasan_pembatalan
            );
        } catch (\RuntimeException $exception) {
            $this->addError('alasan_pembatalan', $exception->getMessage());
            return;
        }

        $this->batalAjukanPembatalan();
        session()->flash('pesan', 'Permintaan pembatalan dikirim untuk persetujuan admin/keuangan.');
    }

    public function batalkanLangsungOlehAdmin(int $pembayaranId): void
    {
        abort_unless(auth()->user()?->peran === 'admin', 403);
        $this->validate(['alasan_pembatalan' => 'required|string|min:8|max:1000']);

        try {
            app(\App\Services\PembatalanPembayaranService::class)->batalkanLangsungOlehAdmin(
                $pembayaranId,
                (int) auth()->id(),
                $this->alasan_pembatalan
            );
        } catch (\RuntimeException $exception) {
            $this->addError('alasan_pembatalan', $exception->getMessage());
            return;
        }

        $this->batalAjukanPembatalan();
        session()->flash('pesan', 'Admin membatalkan transaksi langsung. Alasan, keputusan, transaksi asli, dan catatan pembalik tersimpan di audit.');
    }

    public function render()
    {
        $hasilMahasiswa = Mahasiswa::with('prodi')
            ->when($this->cari_mahasiswa, fn ($q) => $q->where(function ($sub) {
                $sub->where('nama_lengkap', 'like', '%' . $this->cari_mahasiswa . '%')
                    ->orWhere('nim', 'like', '%' . $this->cari_mahasiswa . '%');
            }))
            ->orderBy('nama_lengkap')
            ->limit(8)
            ->get();

        $mahasiswaTerpilih = $this->mahasiswa_id
            ? Mahasiswa::with('prodi')->find($this->mahasiswa_id)
            : null;

        $tagihan = $this->mahasiswa_id
            ? TagihanMahasiswa::with(['kategori', 'periode'])
                ->where('mahasiswa_id', $this->mahasiswa_id)
                ->whereIn('status', ['belum_bayar', 'sebagian'])
                ->get()
            : collect();

        $totalSisaTerpilih = $tagihan
            ->whereIn('id', $this->tagihan_ids)
            ->sum(fn ($item) => (float) $item->sisa_nominal);

        $menunggu = TagihanMahasiswa::with(['mahasiswa', 'kategori'])
            ->whereNotNull('bukti_pembayaran')
            ->whereIn('status', ['belum_bayar', 'sebagian'])
            ->latest('tanggal_pengajuan')
            ->limit(10)
            ->get();

        $pembayaranTerbaru = PembayaranTagihan::with([
            'tagihan.mahasiswa',
            'tagihan.kategori',
            'permintaanPembatalan.pengaju',
            'permintaanPembatalan.pemutus',
            'pencatat',
        ])->latest('id')->limit(100)->get()
            ->groupBy(fn ($item) => $item->transaction_group_id ?: 'pembayaran-' . $item->id)
            ->map(function ($items) {
                $pertama = $items->first();
                return [
                    'id' => $pertama->id,
                    'transaction_group_id' => $pertama->transaction_group_id,
                    'pembayaran' => $items,
                    'nominal' => $items->sum('nominal'),
                    'status' => $pertama->status,
                    'nama_mahasiswa' => $pertama->tagihan?->mahasiswa?->nama_lengkap ?? 'Mahasiswa',
                    'nim' => $pertama->tagihan?->mahasiswa?->nim,
                    'tanggal_bayar' => $items->max('tanggal_bayar'),
                    'permintaan' => $pertama->permintaanPembatalan,
                ];
            })->take(10)->values();

        return view('livewire.keuangan.kasir', compact('hasilMahasiswa', 'mahasiswaTerpilih', 'tagihan', 'menunggu', 'totalSisaTerpilih', 'pembayaranTerbaru'))
            ->layout('layouts.kasir');
    }
}
