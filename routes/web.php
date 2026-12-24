<?php

use Illuminate\Support\Facades\Route;

// Import semua Komponen Livewire
use App\Livewire\Akademik\Mahasiswa;
use App\Livewire\Akademik\Prodi;
use App\Livewire\Keuangan\Tagihan; // Pastikan baris ini ada agar tidak error lagi
use App\Livewire\Keuangan\Kategori;
use App\Livewire\Mahasiswa\TagihanSaya;
use App\Livewire\Keuangan\TagihanPerorangan;
use App\Livewire\Keuangan\SinkronisasiTagihan;
use App\Livewire\Keuangan\KonfirmasiPembayaran;
use App\Http\Controllers\Keuangan\KuitansiController;
use App\Http\Controllers\Keuangan\BuktiPembayaranController;
use App\Http\Controllers\Keuangan\LaporanCetakController;
use App\Http\Controllers\Keuangan\LaporanGlobalController;
use App\Http\Controllers\Keuangan\LaporanPembayaranMahasiswaController;
use App\Livewire\Keuangan\Laporan;
use App\Livewire\Keuangan\LaporanGlobal;
use App\Livewire\Akademik\Periode; // Import yang baru
use App\Livewire\Keuangan\KasUmum;
use App\Livewire\Keuangan\KategoriKas;
use App\Livewire\Keuangan\KelolaTagihan;
use App\Livewire\Keuangan\Kasir;
use App\Livewire\Keuangan\PembatalanPembayaran;
use App\Livewire\Keuangan\RiwayatPembayaran;
use App\Livewire\Keuangan\KuitansiGlobal;
use App\Livewire\Keuangan\LaporanPembayaranMahasiswa;
use App\Livewire\Admin\UserIndex;
use App\Livewire\Keuangan\RekeningKas;


Route::middleware(['auth:sanctum', 'verified', 'cek_peran:admin'])->group(function () {
    Route::get('/admin/users', UserIndex::class)->name('admin.users');
});


// 1. Halaman Utama (Welcome)
Route::get('/', function () {
    return view('welcome');
});

// 2. Route yang dilindungi Login
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    // Halaman Dashboard Umum (Semua user yang login bisa akses)
    Route::get('/dashboard', function () {
        if (auth()->user()?->peran === 'kasir') {
            return redirect()->route('keuangan.kasir');
        }

        if (auth()->user()?->peran === 'mahasiswa') {
            $mahasiswa = \App\Models\Mahasiswa::with('prodi')
                ->where('user_id', auth()->id())
                ->first();

            $tagihan = $mahasiswa
                ? \App\Models\TagihanMahasiswa::where('mahasiswa_id', $mahasiswa->id_mhs)->get()
                : collect();

            $pembayaranTerbaru = $mahasiswa
                ? \App\Models\PembayaranTagihan::with('tagihan.kategori')
                ->whereHas('tagihan', fn($query) => $query->where('mahasiswa_id', $mahasiswa->id_mhs))
                ->where('status', '!=', 'dibatalkan')
                ->latest('tanggal_bayar')
                ->limit(5)
                ->get()
                : collect();

            return view('dashboard-mahasiswa', [
                'mahasiswa' => $mahasiswa,
                'totalKewajiban' => $tagihan->sum(fn($item) => $item->total_harus_bayar),
                'totalDibayar' => $tagihan->sum(fn($item) => (float) ($item->total_dibayar ?? 0)),
                'sisaTagihan' => $tagihan->sum(fn($item) => (float) ($item->sisa_nominal ?? 0)),
                'jumlahTagihan' => $tagihan->count(),
                'pembayaranTerbaru' => $pembayaranTerbaru,
            ]);
        }

        return view('dashboard');
    })->name('dashboard');

    // --- GRUP AKADEMIK (Hanya Admin & Akademik) ---
    Route::middleware(['cek_peran:admin,akademik'])->group(function () {
        Route::get('/akademik/periode', Periode::class)->name('periode.index');
        Route::get('/prodi', Prodi::class)->name('prodi');
        Route::get('/mahasiswa', Mahasiswa::class)->name('mahasiswa');
    });

    // --- GRUP KEUANGAN (Hanya Admin & Keuangan) ---
    Route::middleware(['cek_peran:admin,keuangan,kasir'])->group(function () {
        Route::get('/keuangan/tagihan', Tagihan::class)->name('tagihan.index');
        Route::get('/keuangan/kategori', Kategori::class)->name('kategori.index');
        Route::get('/keuangan/tagihan-perorangan', TagihanPerorangan::class)->name('tagihan.perorangan');
        Route::get('/keuangan/sinkronisasi-tagihan', SinkronisasiTagihan::class)->name('tagihan.sinkronisasi');
        Route::get('/keuangan/konfirmasi', KonfirmasiPembayaran::class)->name('konfirmasi.index');
        Route::get('/keuangan/pembayaran/cetak/{id}', [KuitansiController::class, 'cetakPembayaran'])->name('keuangan.pembayaran.cetak');
        Route::get('/keuangan/bukti-pembayaran/{tagihan}', [BuktiPembayaranController::class, 'show'])->name('keuangan.bukti-pembayaran');
        Route::get('/keuangan/laporan', Laporan::class)->name('keuangan.laporan');
        Route::get('/keuangan/laporan/cetak', [LaporanCetakController::class, 'cetak'])->name('keuangan.laporan.cetak');
        Route::get('/keuangan/cetak-tunggakan/{periode_id}/{mahasiswa_id?}', [LaporanCetakController::class, 'cetakTunggakan'])->name('keuangan.cetak-tunggakan');
        Route::get('/kuitansi/cetak/{id}', [KuitansiController::class, 'cetak'])->name('kuitansi.cetak');
        Route::get('/keuangan/laporan-global', LaporanGlobal::class)->name('keuangan.laporan-global');
        Route::get('/keuangan/laporan-global/cetak', [LaporanGlobalController::class, 'cetak'])->name('keuangan.laporan-global.cetak');
        Route::get('/keuangan/kas-umum', KasUmum::class)->name('keuangan.kas');
        Route::get('/keuangan/rekening-kas', RekeningKas::class)->name('keuangan.rekening-kas');
        Route::get('/keuangan/kategori-kas', KategoriKas::class)->name('keuangan.kategori-kas');
        Route::get('/keuangan/kelola-tagihan', KelolaTagihan::class)->name('keuangan.kelola-tagihan');
        Route::get('/keuangan/kasir', Kasir::class)->name('keuangan.kasir');
        Route::get('/keuangan/riwayat-pembayaran', RiwayatPembayaran::class)->name('keuangan.riwayat-pembayaran');
        Route::get('/keuangan/kuitansi-global', KuitansiGlobal::class)->name('keuangan.kuitansi-global');
        Route::get('/keuangan/laporan-pembayaran-mahasiswa', LaporanPembayaranMahasiswa::class)->name('keuangan.laporan-pembayaran-mahasiswa');
        Route::get('/keuangan/laporan-pembayaran-mahasiswa/{mahasiswa}/cetak', [LaporanPembayaranMahasiswaController::class, 'cetak'])->name('keuangan.laporan-pembayaran-mahasiswa.cetak');
        Route::get('/keuangan/kuitansi/mahasiswa/{mahasiswa}/cetak', [KuitansiController::class, 'cetakSemuaPembayaran'])->name('keuangan.kuitansi.mahasiswa.cetak');
    });

    Route::middleware(['cek_peran:admin,keuangan'])->group(function () {
        Route::get('/keuangan/pembatalan-pembayaran', PembatalanPembayaran::class)->name('keuangan.pembatalan.index');
    });


    // Tambahkan grup baru khusus mahasiswa
    Route::middleware(['cek_peran:mahasiswa'])->group(function () {
        Route::get('/tagihan-saya', TagihanSaya::class)->name('mahasiswa.tagihan');
    });
});

// Rute di bawah ini sengaja bisa dibuka tanpa login, tetapi hanya lewat
// tautan bertanda tangan (signed URL) dari kuitansi atau laporan.
Route::get('/kuitansi/verifikasi/{id}', [KuitansiController::class, 'verifikasiPembayaran'])->middleware('signed')->name('keuangan.kuitansi.verifikasi');
Route::get('/kuitansi/bagikan/{id}', [KuitansiController::class, 'cetakPembayaran'])->middleware('signed')->name('kuitansi.bagikan');
Route::get('/kuitansi/mahasiswa/{mahasiswa}/bagikan', [KuitansiController::class, 'cetakSemuaPembayaran'])->middleware('signed')->name('keuangan.kuitansi.mahasiswa.bagikan');
Route::get('/kuitansi/mahasiswa/{mahasiswa}/verifikasi', [KuitansiController::class, 'verifikasiSemuaPembayaran'])->middleware('signed')->name('keuangan.kuitansi.mahasiswa.verifikasi');
Route::get('/laporan/mahasiswa/{mahasiswa}/pembayaran', [LaporanPembayaranMahasiswaController::class, 'cetak'])
    ->middleware('signed')->name('keuangan.laporan-pembayaran-mahasiswa.bagikan');
