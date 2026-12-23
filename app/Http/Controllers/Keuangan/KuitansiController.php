<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\TagihanMahasiswa;
use App\Models\PembayaranTagihan;
use App\Models\Mahasiswa;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class KuitansiController extends Controller
{
    public function cetak($id)
    {
        $tagihan = TagihanMahasiswa::with(['mahasiswa.prodi', 'kategori'])->findOrFail($id);

        if ($tagihan->status !== 'lunas') {
            return "Tagihan belum lunas, kuitansi tidak dapat dicetak.";
        }

        return view('keuangan.kuitansi', compact('tagihan'));
    }

    public function cetakPembayaran($id)
    {
        $pembayaran = PembayaranTagihan::with([
            'tagihan.mahasiswa.prodi',
            'tagihan.kategori',
            'tagihan.periode',
        ])->findOrFail($id);

        abort_if($pembayaran->status === 'dibatalkan', 404, 'Kuitansi transaksi yang dibatalkan tidak tersedia.');

        $urlVerifikasi = URL::signedRoute('keuangan.kuitansi.verifikasi', ['id' => $pembayaran->id]);
        $qrCode = (new Writer(new ImageRenderer(new RendererStyle(220, 1), new SvgImageBackEnd())))
            ->writeString($urlVerifikasi);
        $qrCode = preg_replace('/<\?xml.*?\?>\s*/', '', $qrCode) ?? $qrCode;

        return view('keuangan.kuitansi-pembayaran', compact('pembayaran', 'urlVerifikasi', 'qrCode'));
    }

    public function verifikasiPembayaran($id)
    {
        $pembayaran = PembayaranTagihan::with([
            'tagihan.mahasiswa.prodi',
            'tagihan.kategori',
        ])->findOrFail($id);

        return view('keuangan.verifikasi-kuitansi', [
            'pembayaran' => $pembayaran,
            'valid' => $pembayaran->status === 'tercatat',
        ]);
    }

    public function cetakSemuaPembayaran(int $mahasiswaId)
    {
        $mahasiswa = Mahasiswa::with('prodi')->findOrFail($mahasiswaId);
        $terbit = now()->timestamp;
        $batasWaktuData = \Illuminate\Support\Carbon::createFromTimestamp($terbit);
        $pembayaran = PembayaranTagihan::with([
            'tagihan.mahasiswa.prodi', 'tagihan.kategori', 'tagihan.periode',
        ])->whereHas('tagihan', fn ($query) => $query->where('mahasiswa_id', $mahasiswaId))
            ->where('status', 'tercatat')
            ->where('created_at', '<=', $batasWaktuData)
            ->orderBy('tanggal_bayar')
            ->orderBy('id')
            ->get();

        abort_if($pembayaran->isEmpty(), 404, 'Belum ada pembayaran tercatat untuk mahasiswa ini.');

        $idSnapshot = $pembayaran->pluck('id')->sort()->implode(',');
        $totalSnapshot = number_format((float) $pembayaran->sum('nominal'), 2, '.', '');
        $urlVerifikasi = URL::signedRoute('keuangan.kuitansi.mahasiswa.verifikasi', [
            'mahasiswa' => $mahasiswaId,
            'terbit' => $terbit,
            'jumlah' => $pembayaran->count(),
            'total' => $totalSnapshot,
            'hash' => hash('sha256', $idSnapshot),
        ]);
        $svg = (new Writer(new ImageRenderer(new RendererStyle(220, 1), new SvgImageBackEnd())))
            ->writeString($urlVerifikasi);
        $qrCode = preg_replace('/<\?xml.*?\?>\s*/', '', $svg) ?? $svg;

        return view('keuangan.kuitansi-pembayaran-mahasiswa', compact(
            'mahasiswa', 'pembayaran', 'urlVerifikasi', 'qrCode', 'terbit'
        ));
    }

    public function verifikasiSemuaPembayaran(int $mahasiswaId)
    {
        $mahasiswa = Mahasiswa::with('prodi')->findOrFail($mahasiswaId);
        $terbit = filter_var(request()->query('terbit'), FILTER_VALIDATE_INT);
        $jumlahSnapshot = filter_var(request()->query('jumlah'), FILTER_VALIDATE_INT);
        $totalSnapshot = request()->query('total');
        $hashSnapshot = request()->query('hash');
        abort_unless(
            $terbit && $terbit <= now()->timestamp && $jumlahSnapshot && is_numeric($totalSnapshot)
                && is_string($hashSnapshot) && preg_match('/^[a-f0-9]{64}$/', $hashSnapshot),
            403,
            'Data verifikasi kuitansi tidak valid.'
        );
        $pembayaran = PembayaranTagihan::with(['tagihan.kategori'])
            ->whereHas('tagihan', fn ($query) => $query->where('mahasiswa_id', $mahasiswaId))
            ->where('created_at', '<=', \Illuminate\Support\Carbon::createFromTimestamp($terbit))
            ->orderBy('tanggal_bayar')
            ->orderBy('id')
            ->get();

        $pembayaranTercatat = $pembayaran->where('status', 'tercatat')->values();
        $hashSekarang = hash('sha256', $pembayaranTercatat->pluck('id')->sort()->implode(','));
        $totalSekarang = number_format((float) $pembayaranTercatat->sum('nominal'), 2, '.', '');
        $valid = $pembayaranTercatat->count() === $jumlahSnapshot
            && hash_equals((string) $totalSnapshot, $totalSekarang)
            && hash_equals($hashSnapshot, $hashSekarang);
        $pembayaranVerifikasi = $valid ? $pembayaranTercatat : $pembayaran;

        return view('keuangan.verifikasi-kuitansi-mahasiswa', [
            'mahasiswa' => $mahasiswa,
            'pembayaran' => $pembayaranVerifikasi,
            'valid' => $valid,
        ]);
    }
}
