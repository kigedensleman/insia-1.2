<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kuitansi Pembayaran #{{ $pembayaran->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 40px; color: #222; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .title { text-align: center; font-size: 18px; font-weight: bold; text-decoration: underline; margin: 25px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px 0; vertical-align: top; }
        .amount { font-size: 18px; font-weight: bold; }
        .summary { margin-top: 20px; border: 1px solid #aaa; padding: 12px; }
        .footer { margin-top: 55px; float: right; text-align: center; width: 220px; }
        .verification { margin-top: 35px; display: flex; align-items: center; gap: 16px; border-top: 1px solid #aaa; padding-top: 16px; clear: both; }
        .verification svg { width: 110px; height: 110px; }
        .verification p { margin: 4px 0; }
        .btn-print { background: #2563eb; color: #fff; border: 0; padding: 10px 16px; cursor: pointer; font-weight: bold; margin-bottom: 20px; }
        @media print { .btn-print { display: none; } }
    </style>
</head>
<body>
    <button onclick="window.print()" class="btn-print">Cetak Kuitansi</button>

    <div class="header">
        <h2 style="margin:0">SISTEM KEUANGAN KAMPUS</h2>
        <p style="margin:0">Bukti Pembayaran Mahasiswa</p>
    </div>

    <p style="text-align:right">No. Kuitansi: <strong>#PAY-{{ $pembayaran->id }}-{{ $pembayaran->tanggal_bayar->format('Ymd') }}</strong></p>
    <div class="title">BUKTI PEMBAYARAN CICILAN</div>

    <table>
        <tr><td width="170">Mahasiswa</td><td>: <strong>{{ strtoupper($pembayaran->tagihan->mahasiswa->nama_lengkap) }}</strong></td></tr>
        <tr><td>NIM / Program Studi</td><td>: {{ $pembayaran->tagihan->mahasiswa->nim ?: '-' }} / {{ $pembayaran->tagihan->mahasiswa->prodi->nama_prodi }}</td></tr>
        <tr><td>Komponen Biaya</td><td>: {{ $pembayaran->tagihan->kategori->nama_kategori }}</td></tr>
        <tr><td>Cakupan Kewajiban</td><td>: {{ $pembayaran->tagihan->cakupan_tagihan }}</td></tr>
        <tr><td>Tanggal Pembayaran</td><td>: {{ $pembayaran->tanggal_bayar->format('d/m/Y H:i') }}</td></tr>
        <tr><td>Metode</td><td>: {{ ucfirst($pembayaran->metode) }}</td></tr>
        <tr><td>Nominal Pembayaran</td><td>: <span class="amount">Rp {{ number_format($pembayaran->nominal) }}</span></td></tr>
    </table>

    <div class="summary">
        <strong>Ringkasan Kewajiban Setelah Pembayaran</strong><br><br>
        Total kewajiban: Rp {{ number_format($pembayaran->tagihan->total_harus_bayar) }}<br>
        Total sudah dibayar: Rp {{ number_format($pembayaran->tagihan->total_dibayar) }}<br>
        Sisa kewajiban: Rp {{ number_format($pembayaran->tagihan->sisa_nominal) }}<br>
        Status: {{ strtoupper(str_replace('_', ' ', $pembayaran->tagihan->status)) }}
    </div>

    <div class="footer">
        <p>Indramayu, {{ now()->format('d/m/Y') }}</p>
        <p style="margin-top:60px"><strong>( Bagian Keuangan )</strong></p>
    </div>

    <div class="verification">
        {!! $qrCode !!}
        <div>
            <strong>Verifikasi keaslian kuitansi</strong>
            <p>Pindai QR ini untuk memeriksa data dan status pembayaran pada sistem kampus.</p>
            <p style="font-size:10px;word-break:break-all">{{ $urlVerifikasi }}</p>
        </div>
    </div>
</body>
</html>
