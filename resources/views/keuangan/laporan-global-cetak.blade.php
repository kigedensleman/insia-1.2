<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Global Keuangan</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color:#222; margin:25px; }
        h1 { font-size:20px; margin:0; } h2 { font-size:14px; margin:22px 0 8px; border-bottom:1px solid #222; padding-bottom:4px; }
        .header { text-align:center; border-bottom:2px solid #000; padding-bottom:10px; }
        .filter { margin:12px 0; padding:8px; border:1px solid #bbb; background:#f7f7f7; }
        .cards { display:grid; grid-template-columns:repeat(4,1fr); gap:8px; margin:12px 0; }
        .card { border:1px solid #aaa; padding:8px; } .card strong { display:block; font-size:14px; margin-top:4px; }
        table { width:100%; border-collapse:collapse; margin-bottom:14px; } th,td { border:1px solid #999; padding:5px; } th { background:#eee; text-align:left; } .right { text-align:right; }
        .btn { background:#2563eb; color:#fff; border:0; padding:9px 14px; cursor:pointer; font-weight:bold; margin-bottom:12px; }
        @media print { .btn { display:none; } }
    </style>
</head>
<body>
    <button onclick="window.print()" class="btn">CETAK LAPORAN</button>
    <div class="header"><h1>LAPORAN GLOBAL KEUANGAN</h1><div>Sistem Informasi Keuangan Kampus</div></div>
    <div class="filter">
        Periode: {{ $periode ? $periode->tahun_ajaran . ' - ' . $periode->semester : 'Semua Periode' }} |
        Angkatan: {{ $filters['angkatan'] === 'semua' ? 'Semua' : $filters['angkatan'] }} |
        Program Studi: {{ $prodi?->nama_prodi ?? 'Semua' }} |
        Status: {{ $filters['status_tagihan'] === 'semua' ? 'Semua' : strtoupper(str_replace('_', ' ', $filters['status_tagihan'])) }}<br>
        Tanggal: {{ $filters['tanggal_mulai'] ?: 'awal' }} s.d. {{ $filters['tanggal_selesai'] ?: 'akhir' }} |
        Dicetak: {{ now()->format('d/m/Y H:i') }}
    </div>
    <div class="cards">
        <div class="card">Total Kewajiban<strong>Rp {{ number_format($ringkasan['total_kewajiban']) }}</strong></div>
        <div class="card">Total Dibayar<strong>Rp {{ number_format($ringkasan['total_dibayar']) }}</strong></div>
        <div class="card">Total Tunggakan<strong>Rp {{ number_format($ringkasan['total_tunggakan']) }}</strong></div>
        <div class="card">Saldo Kas<strong>Rp {{ number_format($ringkasan['saldo_kas']) }}</strong></div>
    </div>

    @if($jenis_laporan === 'semua' || $jenis_laporan === 'tagihan')
    <h2>TAGIHAN DAN TUNGGAKAN</h2>
    <table><thead><tr><th>Mahasiswa</th><th>Komponen</th><th>Cakupan</th><th class="right">Kewajiban</th><th class="right">Dibayar</th><th class="right">Sisa</th><th>Status</th></tr></thead><tbody>
    @forelse($tagihan as $item)<tr><td>{{ $item->mahasiswa?->nama_lengkap }} ({{ $item->mahasiswa?->nim ?: '-' }})</td><td>{{ $item->kategori?->nama_kategori }}</td><td>{{ $item->cakupan_tagihan }}</td><td class="right">Rp {{ number_format($item->total_harus_bayar) }}</td><td class="right">Rp {{ number_format($item->total_dibayar) }}</td><td class="right">Rp {{ number_format($item->sisa_nominal) }}</td><td>{{ strtoupper(str_replace('_', ' ', $item->status)) }}</td></tr>@empty<tr><td colspan="7">Tidak ada data.</td></tr>@endforelse
    </tbody></table>
    @endif

    @if($jenis_laporan === 'semua' || $jenis_laporan === 'pembayaran')
    <h2>RIWAYAT PEMBAYARAN MAHASISWA</h2>
    <table><thead><tr><th>Tanggal</th><th>Mahasiswa</th><th>Komponen</th><th>Cakupan</th><th class="right">Nominal</th><th>Metode</th></tr></thead><tbody>
    @forelse($pembayaran as $payment)<tr><td>{{ $payment->tanggal_bayar?->format('d/m/Y H:i') }}</td><td>{{ $payment->tagihan?->mahasiswa?->nama_lengkap }}</td><td>{{ $payment->tagihan?->kategori?->nama_kategori }}</td><td>{{ $payment->tagihan?->cakupan_tagihan }}</td><td class="right">Rp {{ number_format($payment->nominal) }}</td><td>{{ $payment->metode }}</td></tr>@empty<tr><td colspan="6">Tidak ada data.</td></tr>@endforelse
    </tbody></table>
    @endif

    @if($jenis_laporan === 'semua' || $jenis_laporan === 'kas')
    <h2>RIWAYAT KAS UMUM</h2>
    <table><thead><tr><th>Tanggal</th><th>Keterangan</th><th>Kategori</th><th>Sumber</th><th class="right">Masuk</th><th class="right">Keluar</th></tr></thead><tbody>
    @forelse($kas as $item)<tr><td>{{ $item->tanggal?->format('d/m/Y') }}</td><td>{{ $item->keterangan }}</td><td>{{ $item->kategori_relasi?->nama_kategori ?? $item->kategori }}</td><td>{{ $item->sumber_transaksi }}</td><td class="right">{{ $item->jenis === 'masuk' ? 'Rp '.number_format($item->nominal) : '-' }}</td><td class="right">{{ $item->jenis === 'keluar' ? 'Rp '.number_format($item->nominal) : '-' }}</td></tr>@empty<tr><td colspan="6">Tidak ada data.</td></tr>@endforelse
    </tbody></table>
    @endif
</body>
</html>
