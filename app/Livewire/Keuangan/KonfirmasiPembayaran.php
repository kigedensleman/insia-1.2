<?php

namespace App\Livewire\Keuangan;

use Livewire\Component;
use App\Models\TagihanMahasiswa;
use App\Models\KasUmum;
use App\Models\KategoriKas;
use App\Models\PembayaranTagihan;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;

class KonfirmasiPembayaran extends Component
{
    use WithPagination;

    public $cari = '';
    public $hanya_ada_bukti = true;
    public $nominal_bayar = [];
    public $id_konfirmasi;

    public function bukaKonfirmasi($id): void
    {
        TagihanMahasiswa::findOrFail($id);
        $this->id_konfirmasi = $id;
    }

    public function tutupKonfirmasi(): void
    {
        $this->id_konfirmasi = null;
    }

    public function prosesBayar($id, string $aksi = 'simpan')
    {
        if (!in_array($aksi, ['simpan', 'cetak'], true)) {
            $aksi = 'simpan';
        }

        $tagihan = TagihanMahasiswa::with(['mahasiswa', 'kategori'])->find($id);
        
        if ($tagihan) {
            $nominalInput = $this->nominal_bayar[$id] ?? null;
            $nominalBersih = is_numeric($nominalInput) && (float) $nominalInput > 0
                ? (float) $nominalInput
                : (float) ($tagihan->nominal_pengajuan ?? 0);
            $sisaSaatIni = (float) ($tagihan->sisa_nominal ?? $tagihan->total_harus_bayar);

            if ($nominalBersih <= 0 || $nominalBersih > $sisaSaatIni) {
                session()->flash('error', 'Nominal cicilan tidak valid atau melebihi sisa kewajiban.');
                return;
            }

            $pembayaranId = null;

            try {
                DB::transaction(function () use ($tagihan, $nominalBersih, &$pembayaranId) {
                $tagihanTerkunci = TagihanMahasiswa::with(['mahasiswa', 'kategori'])
                    ->whereKey($tagihan->id)
                    ->whereIn('status', ['belum_bayar', 'sebagian'])
                    ->lockForUpdate()
                    ->firstOrFail();
                $sisaTerkini = (float) ($tagihanTerkunci->sisa_nominal ?? $tagihanTerkunci->total_harus_bayar);
                if ($nominalBersih <= 0 || $nominalBersih > $sisaTerkini) {
                    throw new \RuntimeException('Nominal cicilan tidak valid karena sisa tagihan berubah. Muat ulang halaman dan periksa kembali.');
                }

                $kategoriKas = KategoriKas::firstOrCreate(
                    ['nama_kategori' => 'Pendapatan Mahasiswa'],
                    ['jenis' => 'masuk']
                );

                $pembayaran = PembayaranTagihan::create([
                    'transaction_group_id' => (string) \Illuminate\Support\Str::uuid(),
                    'dicatat_oleh' => auth()->id(),
                    'tagihan_mahasiswa_id' => $tagihanTerkunci->id,
                    'nominal' => $nominalBersih,
                    'tanggal_bayar' => now(),
                    'metode' => 'kasir',
                    'keterangan' => 'Cicilan kewajiban mahasiswa' . ($tagihan->nominal_pengajuan ? ' (pengajuan mahasiswa)' : ''),
                    'bukti_pembayaran' => $tagihan->bukti_pembayaran,
                ]);

                $rekeningKas = \App\Models\RekeningKas::pastikanUntukUser(auth()->user());

                $kas = KasUmum::create([
                    'tanggal' => now(),
                    'jenis' => 'masuk',
                    'keterangan' => "Cicilan " . $tagihanTerkunci->kategori->nama_kategori . " - " . $tagihanTerkunci->mahasiswa->nama_lengkap . " (" . ($tagihanTerkunci->mahasiswa->nim ?: '-') . ")",
                    'nominal' => $nominalBersih,
                    'kategori_kas_id' => $kategoriKas->id,
                    'tagihan_mahasiswa_id' => $tagihanTerkunci->id,
                    'rekening_kas_id' => $rekeningKas?->id,
                    'dicatat_oleh' => auth()->id(),
                ]);

                $pembayaran->update(['kas_umum_id' => $kas->id]);
                $pembayaranId = $pembayaran->id;
                $tagihanTerkunci->total_dibayar = (float) $tagihanTerkunci->total_dibayar + $nominalBersih;
                $tagihanTerkunci->hitungSisa();
                // Bukti dan nominal pengajuan sudah dipindahkan ke riwayat pembayaran.
                $tagihanTerkunci->bukti_pembayaran = null;
                $tagihanTerkunci->nominal_pengajuan = null;
                $tagihanTerkunci->tanggal_pengajuan = null;
                $tagihanTerkunci->save();
                });
            } catch (\RuntimeException $exception) {
                session()->flash('error', $exception->getMessage());
                return;
            }

            unset($this->nominal_bayar[$id]);
            $this->id_konfirmasi = null;

            if ($aksi === 'cetak' && $pembayaranId) {
                return redirect()->route('keuangan.pembayaran.cetak', $pembayaranId);
            }

            session()->flash('pesan', '✅ Cicilan ' . $tagihan->mahasiswa->nama_lengkap . ' berhasil dicatat senilai Rp ' . number_format($nominalBersih));
        }
    }

    public function render()
    {
        $query = TagihanMahasiswa::with(['mahasiswa.prodi', 'kategori', 'periode'])
            ->whereHas('mahasiswa', function($q) {
                $q->where('nama_lengkap', 'like', '%'.$this->cari.'%')
                  ->orWhere('nim', 'like', '%'.$this->cari.'%');
            });

        // Halaman konfirmasi hanya berisi pembayaran online yang mengirimkan bukti.
        $query->whereNotNull('bukti_pembayaran')
            ->whereIn('status', ['belum_bayar', 'sebagian']);

        $layout = auth()->user()?->peran === 'kasir' ? 'layouts.kasir' : 'layouts.app';

        return view('livewire.keuangan.konfirmasi-pembayaran', [
            'daftar_tagihan' => $query->latest()->paginate(15),
            'tagihan_konfirmasi' => $this->id_konfirmasi
                ? TagihanMahasiswa::with(['mahasiswa', 'kategori', 'periode'])->find($this->id_konfirmasi)
                : null,
            'jumlah_tunggu' => TagihanMahasiswa::whereNotNull('bukti_pembayaran')->whereIn('status', ['belum_bayar', 'sebagian'])->count()
        ])->layout($layout);
    }
}
