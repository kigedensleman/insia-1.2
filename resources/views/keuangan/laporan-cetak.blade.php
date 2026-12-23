<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan {{ $periode->tahun_ajaran }}</title>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 12px; color: #333; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; text-transform: uppercase; }
        .text-right { text-align: right; }
        .footer { margin-top: 40px; text-align: right; }
        .btn-print { 
            background: #2563eb; color: white; padding: 10px 20px; 
            border: none; border-radius: 5px; cursor: pointer; font-weight: bold;
            margin-bottom: 20px;
        }
        @media print { .btn-print { display: none; } }
    </style>
</head>
<body>

    <!-- Tombol Cetak Manual -->
    <button onclick="window.print()" class="btn-print">KLIK UNTUK CETAK (PRINT)</button>

    <div class="header">
        <h1 style="margin:0; font-size: 20px;">LAPORAN REKAPITULASI PEMBAYARAN MAHASISWA</h1>
        <h2 style="margin:5px 0 0 0; font-size: 16px;">PERIODE {{ strtoupper($periode->tahun_ajaran) }} - SEMESTER KAMPUS {{ strtoupper($periode->semester) }}</h2>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Program Studi</th>
                <th class="text-right">Total Tagihan</th>
                <th class="text-right">Total Lunas</th>
                <th class="text-right">Tunggakan</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $gt_tagihan = 0; 
                $gt_lunas = 0; 
            @endphp

            @forelse($laporan_prodi as $index => $lp)
                <tr>
                    <td style="text-align: center">{{ $index + 1 }}</td>
                    <td>{{ $lp['nama_prodi'] }}</td>
                    <td class="text-right">Rp {{ number_format($lp['total']) }}</td>
                    <td class="text-right">Rp {{ number_format($lp['lunas']) }}</td>
                    <td class="text-right">Rp {{ number_format($lp['tunggakan']) }}</td>
                </tr>
                @php 
                    $gt_tagihan += $lp['total']; 
                    $gt_lunas += $lp['lunas']; 
                @endphp
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Tidak ada data tagihan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #f2f2f2; font-weight: bold;">
                <td colspan="2" style="text-align: center;">GRAND TOTAL</td>
                <td class="text-right">Rp {{ number_format($gt_tagihan) }}</td>
                <td class="text-right">Rp {{ number_format($gt_lunas) }}</td>
                <td class="text-right">Rp {{ number_format($gt_tagihan - $gt_lunas) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
        <br><br><br>
        <p><strong>( Bagian Keuangan Kampus )</strong></p>
    </div>

</body>
</html>
