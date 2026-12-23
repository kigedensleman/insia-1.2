<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Kuitansi #PAY-{{ $pembayaran->id }}</title>
    <style>
        body { margin: 0; padding: 24px 14px; background: #f1f5f9; color: #0f172a; font-family: Arial, sans-serif; }
        main { max-width: 620px; margin: 0 auto; overflow: hidden; border-radius: 18px; background: #fff; box-shadow: 0 10px 30px #0f172a12; }
        header { padding: 24px; color: #fff; background: {{ $valid ? '#047857' : '#b91c1c' }}; }
        header h1 { margin: 0 0 8px; font-size: 22px; }
        header p { margin: 0; }
        section { padding: 22px 24px; }
        dl { display: grid; grid-template-columns: 145px 1fr; gap: 12px; margin: 0; font-size: 14px; }
        dt { color: #64748b; } dd { margin: 0; font-weight: 700; overflow-wrap: anywhere; }
        .note { margin-top: 20px; color: #64748b; font-size: 12px; line-height: 1.5; }
        @media (max-width: 480px) { dl { grid-template-columns: 1fr; gap: 5px; } dd { margin-bottom: 10px; } }
    </style>
</head>
<body>
    <main>
        <header>
            <h1>{{ $valid ? 'Kuitansi Terverifikasi' : 'Pembayaran Tidak Aktif' }}</h1>
            <p>{{ $valid ? 'Data pembayaran ini cocok dengan catatan resmi sistem keuangan kampus.' : 'Pembayaran ini telah dibatalkan atau tidak lagi berstatus tercatat.' }}</p>
        </header>
        <section>
            <dl>
                <dt>Nomor kuitansi</dt><dd>#PAY-{{ $pembayaran->id }}-{{ $pembayaran->tanggal_bayar?->format('Ymd') }}</dd>
                <dt>Nama mahasiswa</dt><dd>{{ $pembayaran->tagihan?->mahasiswa?->nama_lengkap ?? '-' }}</dd>
                <dt>NIM</dt><dd>{{ $pembayaran->tagihan?->mahasiswa?->nim ?: '-' }}</dd>
                <dt>Program studi</dt><dd>{{ $pembayaran->tagihan?->mahasiswa?->prodi?->nama_prodi ?? '-' }}</dd>
                <dt>Komponen tagihan</dt><dd>{{ $pembayaran->tagihan?->kategori?->nama_kategori ?? '-' }}</dd>
                <dt>Tanggal pembayaran</dt><dd>{{ $pembayaran->tanggal_bayar?->format('d/m/Y H:i') ?? '-' }}</dd>
                <dt>Nominal</dt><dd>Rp {{ number_format($pembayaran->nominal, 0, ',', '.') }}</dd>
                <dt>Status saat ini</dt><dd>{{ $valid ? 'Tercatat / sah' : ucfirst(str_replace('_', ' ', $pembayaran->status)) }}</dd>
            </dl>
            <p class="note">Halaman ini mengambil status pembayaran terkini dari sistem. Tautan verifikasi dilindungi tanda tangan aplikasi; perubahan ID atau parameter tautan akan membuat verifikasi gagal.</p>
        </section>
    </main>
</body>
</html>
