<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kuitansi Seluruh Pembayaran - {{ $mahasiswa->nama_lengkap }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 28px; color: #222; }
        .actions { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 20px; }
        .actions a, .actions button { display: inline-block; border: 0; border-radius: 6px; padding: 10px 14px; color: #fff; text-decoration: none; font-weight: bold; cursor: pointer; }
        .print { background: #1d4ed8; } .share { background: #059669; } .copy { background: #475569; }
        .header { text-align: center; border-bottom: 2px solid #222; padding-bottom: 12px; margin-bottom: 16px; }
        .header h1 { margin: 0 0 5px; font-size: 20px; }
        .title { margin: 20px 0; text-align: center; font-size: 17px; font-weight: bold; text-decoration: underline; }
        .student { width: 100%; margin-bottom: 18px; border-collapse: collapse; }
        .student td { padding: 4px 6px 4px 0; }
        table.payments { width: 100%; border-collapse: collapse; }
        .payments th, .payments td { padding: 8px 6px; border: 1px solid #bbb; text-align: left; }
        .payments th { background: #eef2ff; }
        .payments .amount { text-align: right; white-space: nowrap; }
        .total { margin-top: 14px; text-align: right; font-size: 15px; font-weight: bold; }
        .verify { display: flex; align-items: center; gap: 14px; border-top: 1px solid #aaa; margin-top: 28px; padding-top: 14px; }
        .verify svg { width: 105px; height: 105px; }
        .verify p { margin: 4px 0; }
        .url { font-size: 9px; overflow-wrap: anywhere; color: #555; }
        .footer { margin-top: 24px; text-align: right; }
        @media print { body { margin: 15mm; } .actions { display: none; } }
        @media (max-width: 600px) { body { margin: 14px; } .payments th, .payments td { padding: 6px 4px; font-size: 10px; } }
    </style>
</head>
<body>
    @php
        $tautanBagikan = \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'keuangan.kuitansi.mahasiswa.bagikan',
            now()->addDays(30),
            ['mahasiswa' => $mahasiswa->id_mhs]
        );
        $teksBagikan = 'Kuitansi seluruh pembayaran ' . $mahasiswa->nama_lengkap . ': ' . $tautanBagikan;
    @endphp
    <div class="actions">
        <button type="button" class="print" onclick="window.print()">Cetak Kuitansi</button>
        <a class="share" target="_blank" rel="noopener" href="https://wa.me/?text={{ urlencode($teksBagikan) }}">Bagikan via WhatsApp</a>
        <button type="button" class="copy" data-share-url="{{ $tautanBagikan }}" onclick="navigator.clipboard.writeText(this.dataset.shareUrl).then(() => alert('Tautan kuitansi berhasil disalin.')).catch(() => prompt('Salin tautan kuitansi ini:', this.dataset.shareUrl))">Salin tautan</button>
    </div>

    <header class="header">
        <h1>SISTEM KEUANGAN KAMPUS</h1>
        <div>Kuitansi Gabungan Pembayaran Mahasiswa</div>
    </header>
    <p style="text-align:right">No. Kuitansi: <strong>#KUIT-MHS-{{ $mahasiswa->id_mhs }}-{{ now()->format('Ymd') }}</strong></p>
    <div class="title">BUKTI SELURUH PEMBAYARAN TERCATAT</div>

    <table class="student">
        <tr><td width="150">Nama mahasiswa</td><td>: <strong>{{ strtoupper($mahasiswa->nama_lengkap) }}</strong></td></tr>
        <tr><td>NIM</td><td>: {{ $mahasiswa->nim ?: '-' }}</td></tr>
        <tr><td>Program studi</td><td>: {{ $mahasiswa->prodi?->nama_prodi ?? '-' }}</td></tr>
        <tr><td>Angkatan</td><td>: {{ $mahasiswa->angkatan ?: '-' }}</td></tr>
        <tr><td>Dicetak pada</td><td>: {{ now()->format('d/m/Y H:i') }}</td></tr>
    </table>

    <table class="payments">
        <thead><tr><th>No.</th><th>Tanggal</th><th>Komponen / Cakupan Tagihan</th><th>Metode</th><th>No. Pembayaran</th><th class="amount">Nominal</th></tr></thead>
        <tbody>
            @foreach($pembayaran as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->tanggal_bayar?->format('d/m/Y H:i') }}</td>
                    <td>{{ $item->tagihan?->kategori?->nama_kategori ?? 'Tagihan' }}<br><small>{{ $item->tagihan?->cakupan_tagihan ?? '-' }}</small></td>
                    <td>{{ ucfirst($item->metode ?? '-') }}</td>
                    <td>#PAY-{{ $item->id }}</td>
                    <td class="amount">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="total">Total seluruh pembayaran: Rp {{ number_format($pembayaran->sum('nominal'), 0, ',', '.') }}</div>

    <div class="verify">
        {!! $qrCode !!}
        <div>
            <strong>Verifikasi kuitansi</strong>
            <p>Pindai QR untuk memeriksa daftar dan status pembayaran pada sistem kampus.</p>
            <p class="url">{{ $urlVerifikasi }}</p>
        </div>
    </div>
    <div class="footer">Indramayu, {{ now()->format('d/m/Y') }}<br><br><br><strong>( Bagian Keuangan )</strong></div>
</body>
</html>
