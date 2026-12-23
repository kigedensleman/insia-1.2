<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Kuitansi Mahasiswa</title>
    <style>
        body { margin: 0; padding: 24px 14px; background: #f1f5f9; color: #0f172a; font-family: Arial, sans-serif; }
        main { max-width: 760px; margin: 0 auto; overflow: hidden; border-radius: 18px; background: #fff; box-shadow: 0 10px 30px #0f172a12; }
        header { padding: 22px; color: #fff; background: {{ $valid ? '#047857' : '#b91c1c' }}; }
        header h1 { margin: 0 0 8px; font-size: 22px; } header p { margin: 0; }
        section { padding: 22px; }
        .meta { display: grid; grid-template-columns: 140px 1fr; gap: 8px 12px; margin-bottom: 20px; font-size: 14px; }
        .meta span:nth-child(odd) { color: #64748b; } .meta strong { overflow-wrap: anywhere; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { padding: 8px 6px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { color: #475569; background: #f8fafc; }
        .note { margin-top: 18px; color: #64748b; font-size: 12px; line-height: 1.5; }
        @media (max-width: 500px) { .meta { grid-template-columns: 1fr; gap: 4px; } .meta strong { margin-bottom: 8px; } }
    </style>
</head>
<body>
    <main>
        <header>
            <h1>{{ $valid ? 'Kuitansi Gabungan Terverifikasi' : 'Status Kuitansi Perlu Pemeriksaan' }}</h1>
            <p>{{ $valid ? 'Seluruh pembayaran dalam kuitansi ini cocok dengan catatan aktif sistem.' : 'Ada pembayaran dalam kuitansi ini yang sudah dibatalkan atau tidak lagi tercatat aktif.' }}</p>
        </header>
        <section>
            <div class="meta">
                <span>Mahasiswa</span><strong>{{ $mahasiswa->nama_lengkap }}</strong>
                <span>NIM</span><strong>{{ $mahasiswa->nim ?: '-' }}</strong>
                <span>Program studi</span><strong>{{ $mahasiswa->prodi?->nama_prodi ?? '-' }}</strong>
                <span>Jumlah pembayaran</span><strong>{{ $pembayaran->count() }}</strong>
                <span>Total nominal</span><strong>Rp {{ number_format($pembayaran->where('status', 'tercatat')->sum('nominal'), 0, ',', '.') }}</strong>
            </div>
            <table>
                <thead><tr><th>No. pembayaran</th><th>Tanggal</th><th>Komponen</th><th>Nominal</th><th>Status saat ini</th></tr></thead>
                <tbody>
                    @foreach($pembayaran as $item)
                        <tr><td>#PAY-{{ $item->id }}</td><td>{{ $item->tanggal_bayar?->format('d/m/Y H:i') }}</td><td>{{ $item->tagihan?->kategori?->nama_kategori ?? '-' }}</td><td>Rp {{ number_format($item->nominal, 0, ',', '.') }}</td><td>{{ $item->status === 'tercatat' ? 'Tercatat' : ucfirst(str_replace('_', ' ', $item->status)) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
            <p class="note">Verifikasi ini memakai URL bertanda tangan aplikasi dan mencocokkan pembayaran yang sudah tercatat pada waktu kuitansi diterbitkan. Status terkini yang berubah setelah penerbitan akan ditampilkan di atas.</p>
        </section>
    </main>
</body>
</html>
