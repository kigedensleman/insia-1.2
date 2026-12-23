<?php

namespace App\Livewire\Keuangan;

use Livewire\Component;
use App\Models\KasUmum as ModelKasUmum;
use Livewire\WithPagination;

class KasUmum extends Component
{
    use WithPagination;

   public $tanggal, $keterangan, $jenis = 'keluar', $nominal, $kategori_kas_id;
    public $cari = '', $filter_jenis = 'semua', $filter_sumber = 'semua';
    public $form_terbuka = false;
    public ?int $id_edit = null;

    public function mount() {
        $this->tanggal = date('Y-m-d');
        $this->jenis = 'keluar'; // Default pengeluaran
    }

    public function setJenis(string $jenis): void
    {
        if (!in_array($jenis, ['masuk', 'keluar'], true)) {
            return;
        }

        $this->jenis = $jenis;
        $this->form_terbuka = true;
        $this->kategori_kas_id = null;
        $this->resetValidation();
    }

    public function tutupForm(): void
    {
        $this->form_terbuka = false;
        $this->resetValidation();
    }

    public function updatedCari(): void
    {
        $this->resetPage();
    }

    public function updatedFilterJenis(): void
    {
        $this->resetPage();
    }

    public function updatedFilterSumber(): void
    {
        $this->resetPage();
    }

 // Di dalam class KasUmum


public function simpan()
{
    $this->validate([
        'tanggal' => 'required|date',
        'keterangan' => 'required',
        'jenis' => 'required|in:masuk,keluar',
        'nominal' => 'required|numeric|min:1',
        'kategori_kas_id' => 'required|exists:kategori_kas,id',
    ]);

    $kategori = \App\Models\KategoriKas::find($this->kategori_kas_id);
    if (!$kategori || $kategori->jenis !== $this->jenis) {
        $this->addError('kategori_kas_id', 'Kategori tidak sesuai dengan jenis transaksi.');
        return;
    }
    if ($this->jenis === 'keluar' && $this->adalahKategoriPembatalan($kategori->nama_kategori)) {
        $this->addError('kategori_kas_id', 'Pembatalan pembayaran tidak dicatat sebagai pengeluaran. Gunakan kategori Pengembalian Pembayaran Mahasiswa jika uang benar-benar dikembalikan.');
        return;
    }

    $rekening = \App\Models\RekeningKas::pastikanUntukUser(auth()->user());

    \App\Models\KasUmum::create([
        'tanggal' => $this->tanggal,
        'keterangan' => $this->keterangan,
        'jenis' => $this->jenis,
        'nominal' => $this->nominal,
        'kategori_kas_id' => $this->kategori_kas_id,
        'kategori' => $kategori->nama_kategori,
        'rekening_kas_id' => $rekening?->id,
        'dicatat_oleh' => auth()->id(),
    ]);

    $this->reset(['keterangan', 'nominal', 'kategori_kas_id']);
    session()->flash('pesan', '✅ Data Kas Berhasil Disimpan!');
}


public function mulaiEdit(int $id): void
{
    $this->pastikanSuperadmin();
    $kas = ModelKasUmum::findOrFail($id);
    $this->id_edit = $kas->id;
    $this->tanggal = $kas->tanggal?->format('Y-m-d') ?? (string) $kas->tanggal;
    $this->keterangan = $kas->keterangan;
    $this->jenis = $kas->jenis;
    $this->nominal = $kas->nominal;
    $this->kategori_kas_id = $kas->kategori_kas_id;
    $this->resetValidation();
}

public function simpanEdit(): void
{
    $this->pastikanSuperadmin();
    $this->validate([
        'id_edit' => 'required|integer|exists:kas_umum,id',
        'tanggal' => 'required|date',
        'keterangan' => 'required|string|max:255',
        'jenis' => 'required|in:masuk,keluar',
        'nominal' => 'required|numeric|min:1',
        'kategori_kas_id' => 'required|exists:kategori_kas,id',
    ]);

    $kategori = \App\Models\KategoriKas::findOrFail($this->kategori_kas_id);
    if ($kategori->jenis !== $this->jenis) {
        $this->addError('kategori_kas_id', 'Kategori tidak sesuai dengan jenis transaksi.');
        return;
    }
    if ($this->jenis === 'keluar' && $this->adalahKategoriPembatalan($kategori->nama_kategori)) {
        $this->addError('kategori_kas_id', 'Pembatalan pembayaran tidak dicatat sebagai pengeluaran. Gunakan kategori Pengembalian Pembayaran Mahasiswa jika uang benar-benar dikembalikan.');
        return;
    }

    try {
        app(\App\Services\PerubahanBkuService::class)->editKas($this->id_edit, [
            'tanggal' => $this->tanggal,
            'keterangan' => $this->keterangan,
            'jenis' => $this->jenis,
            'nominal' => $this->nominal,
            'kategori_kas_id' => $kategori->id,
            'kategori' => $kategori->nama_kategori,
        ], (int) auth()->id());
    } catch (\RuntimeException $exception) {
        session()->flash('error', $exception->getMessage());
        return;
    }

    $this->id_edit = null;
    $this->reset(['keterangan', 'nominal', 'kategori_kas_id']);
    session()->flash('pesan', 'Transaksi BKU berhasil diperbarui.');
}

public function batalEdit(): void
{
    $this->id_edit = null;
    $this->reset(['keterangan', 'nominal', 'kategori_kas_id']);
    $this->resetValidation();
}

public function hapus(int $id): void
{
    $this->pastikanSuperadmin();
    try {
        app(\App\Services\PerubahanBkuService::class)->hapusKas($id, (int) auth()->id());
    } catch (\RuntimeException $exception) {
        session()->flash('error', $exception->getMessage());
        return;
    }
    session()->flash('pesan', 'Transaksi BKU dan data pembayaran terkait berhasil dihapus. Saldo tagihan dihitung ulang.');
}

private function pastikanSuperadmin(): void
{
    abort_unless(auth()->user()?->peran === 'superadmin', 403);
}

private function adalahKategoriPembatalan(string $nama): bool
{
    return mb_strtolower(trim($nama)) === 'pembatalan pembayaran mahasiswa';
}

public function render()
{
    $query = ModelKasUmum::with(['kategori_relasi', 'permintaanPembatalan'])
        ->when($this->cari !== '', function ($q) {
            $q->where(function ($subQuery) {
                $subQuery->where('keterangan', 'like', '%' . $this->cari . '%')
                    ->orWhereHas('kategori_relasi', fn($kategori) => $kategori->where('nama_kategori', 'like', '%' . $this->cari . '%'));
            });
        })
        ->when($this->filter_jenis !== 'semua', fn($q) => $q->where('jenis', $this->filter_jenis))
        ->when($this->filter_sumber === 'manual', fn($q) => $q->whereNull('tagihan_mahasiswa_id'))
        ->when($this->filter_sumber === 'pembayaran_mahasiswa', fn($q) => $q->whereNotNull('tagihan_mahasiswa_id'));

    $totalMasukQuery = clone $query;
    $totalKeluarQuery = clone $query;
    $totalMasukQuery->where('status', 'tercatat');
    $totalKeluarQuery->where('status', 'tercatat');

    return view('livewire.keuangan.kas-umum', [
        'daftar_kas' => $query->latest('tanggal')->latest('id')->paginate(10),
        'total_masuk' => $totalMasukQuery->where('jenis', 'masuk')->sum('nominal'),
        'total_keluar' => $totalKeluarQuery->where('jenis', 'keluar')->sum('nominal'),
        'pilihan_kategori' => \App\Models\KategoriKas::where('jenis', $this->jenis)
            ->when($this->jenis === 'keluar', fn ($query) => $query->whereRaw('LOWER(TRIM(nama_kategori)) != ?', ['pembatalan pembayaran mahasiswa']))
            ->get(),
    ])->layout('layouts.app');
}
}
