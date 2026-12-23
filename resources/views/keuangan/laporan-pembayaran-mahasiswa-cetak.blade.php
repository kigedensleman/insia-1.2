<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Pembayaran - {{ $dataMahasiswa->nama_lengkap }}</title>
    <style>
        :root { --ink:#1f2937; --muted:#64748b; --line:#d8dee8; --soft:#f5f7fa; --navy:#1e3a5f; --green:#18794e; }
        * { box-sizing:border-box; }
        body { margin:0; background:#edf1f5; color:var(--ink); font-family:Arial,Helvetica,sans-serif; font-size:10.5px; }
        .toolbar { position:sticky; top:0; z-index:10; display:flex; justify-content:flex-end; gap:7px; padding:8px 12px; background:#fff; border-bottom:1px solid var(--line); }
        .toolbar button,.toolbar a { border:0; border-radius:5px; padding:8px 11px; background:#334155; color:#fff; font-size:11px; font-weight:bold; text-decoration:none; cursor:pointer; }
        .toolbar a.whatsapp { background:#16865b; }
        .paper { width:210mm; min-height:297mm; margin:14px auto; padding:10mm 12mm 8mm; background:#fff; box-shadow:0 3px 18px rgb(15 23 42 / 12%); }
        .report-header { display:flex; align-items:flex-start; justify-content:space-between; border-bottom:2px solid var(--navy); padding-bottom:7px; }
        .report-header h1 { margin:0; color:var(--navy); font-size:18px; line-height:1.15; }
        .report-header .subtitle { margin-top:3px; color:var(--muted); font-size:9.5px; }
        .report-code { text-align:right; color:var(--muted); font-size:9px; line-height:1.5; }
        .identity { display:grid; grid-template-columns:1.4fr .8fr .5fr; gap:8px; margin:7px 0; padding:7px 9px; background:var(--soft); border:1px solid var(--line); }
        .identity strong { display:block; margin-bottom:2px; color:#0f172a; font-size:12px; }
        .label { color:var(--muted); font-size:8px; font-weight:bold; text-transform:uppercase; }
        .summary { display:grid; grid-template-columns:repeat(3,1fr); border:1px solid var(--line); margin:7px 0 9px; }
        .summary div { padding:6px 9px; border-right:1px solid var(--line); }
        .summary div:last-child { border-right:0; }
        .summary strong { display:block; margin-top:2px; font-size:13px; }
        .summary .paid { color:var(--green); }
        .summary .remaining { color:#9a3412; }
        table { width:100%; border-collapse:collapse; table-layout:fixed; }
        .bill { margin-top:7px; break-inside:avoid; border:1px solid var(--line); }
        .bill-header { display:grid; grid-template-columns:1fr auto; align-items:center; gap:8px; padding:5px 8px; background:#eef3f8; border-bottom:1px solid var(--line); }
        .bill-title { font-weight:bold; font-size:11px; }
        .bill-meta { margin-top:1px; color:var(--muted); font-size:8.5px; }
        .status { border-radius:20px; padding:3px 7px; white-space:nowrap; font-size:8.5px; font-weight:bold; text-transform:uppercase; }
        .status-paid { color:#166534; background:#dcfce7; }
        .status-partial { color:#92400e; background:#fef3c7; }
        .status-unpaid { color:#991b1b; background:#fee2e2; }
        .amount-table td { width:33.333%; padding:5px 8px; border-right:1px solid var(--line); vertical-align:top; }
        .amount-table td:last-child { border-right:0; }
        .amount-table strong { display:block; margin-top:2px; font-size:11px; }
        .payment-table { border-top:1px solid var(--line); }
        .payment-table th { padding:4px 6px; background:#fafbfc; border-bottom:1px solid var(--line); color:var(--muted); font-size:8px; text-align:left; }
        .payment-table td { padding:4px 6px; border-bottom:1px solid #edf0f4; font-size:9px; }
        .payment-table tr:last-child td { border-bottom:0; }
        .right { text-align:right; }
        .empty-payment { margin:0; padding:5px 8px; border-top:1px solid var(--line); color:var(--muted); font-size:8.5px; }
        .footer-note { margin-top:9px; color:var(--muted); font-size:8px; text-align:right; }
        @media(max-width:800px){ body{background:#fff}.toolbar{position:static}.paper{width:100%;min-height:0;margin:0;padding:16px;box-shadow:none}.identity{grid-template-columns:1fr}.summary{grid-template-columns:1fr}.summary div{border-right:0;border-bottom:1px solid var(--line)}.summary div:last-child{border-bottom:0} }
        @media print {
            @page { size:A4 portrait; margin:8mm; }
            body { background:#fff; font-size:9.5px; }
            .toolbar { display:none; }
            .paper { width:auto; min-height:0; margin:0; padding:0; box-shadow:none; }
            .bill { break-inside:avoid; }
            .identity,.summary,.bill-header { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
        }
    </style>
</head>
<body>
    @unless(request()->routeIs('keuangan.laporan-pembayaran-mahasiswa.bagikan'))
        @php($tautanBagikan = \Illuminate\Support\Facades\URL::temporarySignedRoute('keuangan.laporan-pembayaran-mahasiswa.bagikan', now()->addDays(30), ['mahasiswa' => $dataMahasiswa->id_mhs]))
        <div class="toolbar">
            <button type="button" onclick="window.print()">Cetak laporan</button>
            <a class="whatsapp" target="_blank" rel="noopener" href="https://wa.me/?text={{ urlencode('Laporan rincian pembayaran ' . $dataMahasiswa->nama_lengkap . ': ' . $tautanBagikan) }}">Bagikan WhatsApp</a>
            <button type="button" data-url="{{ $tautanBagikan }}" onclick="navigator.clipboard.writeText(this.dataset.url).then(()=>alert('Tautan laporan disalin'))">Salin tautan</button>
        </div>
    @endunless

    <main class="paper">
        <header class="report-header">
            <div>
                <h1>Rincian Pembayaran Mahasiswa</h1>
                <div class="subtitle">Laporan kewajiban dan riwayat pembayaran</div>
            </div>
            <div class="report-code">Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
        </header>

        <section class="identity">
            <div><span class="label">Nama mahasiswa</span><strong>{{ $dataMahasiswa->nama_lengkap }}</strong></div>
            <div><span class="label">NIM / Program studi</span><strong>{{ $dataMahasiswa->nim ?: '-' }}</strong><div>{{ $dataMahasiswa->prodi?->nama_prodi ?? '-' }}</div></div>
            <div><span class="label">Angkatan</span><strong>{{ $dataMahasiswa->angkatan ?: '-' }}</strong></div>
        </section>

        <section class="summary">
            <div><span class="label">Total kewajiban</span><strong>Rp {{ number_format($totalTagihan,0,',','.') }}</strong></div>
            <div class="paid"><span class="label">Total dibayar</span><strong>Rp {{ number_format($totalDibayar,0,',','.') }}</strong></div>
            <div class="remaining"><span class="label">Total sisa</span><strong>Rp {{ number_format($totalSisa,0,',','.') }}</strong></div>
        </section>

        <?php foreach ($tagihan as $item): ?>
            <?php
                $dibayar = (float) $item->pembayaran->sum('nominal');
                $sisa = max(0, (float) $item->total_harus_bayar - $dibayar);
                $status = $sisa <= 0 ? 'Lunas' : ($dibayar > 0 ? 'Sebagian' : 'Belum dibayar');
                $statusClass = $sisa <= 0 ? 'status-paid' : ($dibayar > 0 ? 'status-partial' : 'status-unpaid');
            ?>
            <article class="bill">
                <div class="bill-header">
                    <div>
                        <div class="bill-title">{{ $item->kategori?->nama_kategori ?? 'Komponen tagihan tidak tersedia' }}</div>
                        <div class="bill-meta">{{ $item->cakupan_tagihan }}<?php if ($item->periode): ?> · {{ $item->periode->tahun_ajaran }} {{ $item->periode->semester }}<?php endif; ?></div>
                    </div>
                    <span class="status {{ $statusClass }}">{{ $status }}</span>
                </div>
                <table class="amount-table"><tr>
                    <td><span class="label">Nilai tagihan</span><strong>Rp {{ number_format($item->total_harus_bayar,0,',','.') }}</strong></td>
                    <td><span class="label">Sudah dibayar</span><strong>Rp {{ number_format($dibayar,0,',','.') }}</strong></td>
                    <td><span class="label">Sisa tagihan</span><strong>Rp {{ number_format($sisa,0,',','.') }}</strong></td>
                </tr></table>

                <?php if ($item->pembayaran->isNotEmpty()): ?>
                    <table class="payment-table">
                        <thead><tr><th style="width:24%">Tanggal</th><th style="width:22%">No. pembayaran</th><th style="width:24%">Metode</th><th class="right" style="width:30%">Nominal</th></tr></thead>
                        <tbody>
                            <?php foreach ($item->pembayaran as $pembayaran): ?>
                                <tr>
                                    <td>{{ $pembayaran->tanggal_bayar?->format('d/m/Y H:i') ?? '-' }}</td>
                                    <td>#PAY-{{ $pembayaran->id }}</td>
                                    <td>{{ ucfirst($pembayaran->metode ?? '-') }}</td>
                                    <td class="right"><strong>Rp {{ number_format($pembayaran->nominal,0,',','.') }}</strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="empty-payment">Belum ada pembayaran tercatat untuk tagihan ini.</p>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>

        <?php if ($tagihan->isEmpty()): ?>
            <p class="empty-payment">Mahasiswa ini belum memiliki tagihan.</p>
        <?php endif; ?>

        <div class="footer-note">Dokumen ini merupakan laporan rincian pembayaran mahasiswa.</div>
    </main>
</body>
</html>
