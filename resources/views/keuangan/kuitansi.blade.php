<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kuitansi_{{ $tagihan->mahasiswa->nim }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; margin: 40px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; text-decoration: underline; }
        .content table { width: 100%; border-collapse: collapse; }
        .content td { padding: 8px 0; }
        .footer { margin-top: 50px; float: right; text-align: center; width: 200px; }
        .btn-print { background: #444; color: #fff; padding: 10px; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        @media print { .btn-print { display: none; } }
    </style>
</head>
<body>
    <a href="#" onclick="window.print()" class="btn-print">Cetak Kuitansi</a>

    <div class="header">
        <h2 style="margin:0">SISTEM KEUANGAN KAMPUS</h2>
        <p style="margin:0">Jl. Raya Kampus No. 123, Indramayu</p>
    </div>

    <p style="text-align: right">No. Kuitansi: #PAY-{{ $tagihan->id }}-{{ date('Ymd') }}</p>
    <div style="text-align: center" class="title">KUITANSI PEMBAYARAN</div>

    <div class="content" style="margin-top: 30px;">
        <table>
            <tr>
                <td width="150">Telah Diterima Dari</td>
                <td>: <strong>{{ strtoupper($tagihan->mahasiswa->nama_lengkap) }}</strong></td>
            </tr>
            <tr>
                <td>NIM / Prodi</td>
                <td>: {{ $tagihan->mahasiswa->nim }} / {{ $tagihan->mahasiswa->prodi->nama_prodi }}</td>
            </tr>
            <tr>
                <td>Untuk Pembayaran</td>
                <td>: {{ $tagihan->kategori->nama_kategori }}</td>
            </tr>
            <tr>
                <td>Jumlah Pembayaran</td>
                <td>: <span style="font-size: 16px; font-weight: bold;">Rp {{ number_format($tagihan->total_dibayar ?: $tagihan->total_harus_bayar) }}</span></td>
            </tr>
            <tr>
                <td>Terbilang</td>
                <td>: <em># {{ ucfirst(trim(\Illuminate\Support\Str::words('lima juta rupiah', 10))) }} #</em></td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Indramayu, {{ date('d F Y') }}</p>
        <p style="margin-top: 60px;"><strong>( Bagian Keuangan )</strong></p>
    </div>
</body>
</html>
