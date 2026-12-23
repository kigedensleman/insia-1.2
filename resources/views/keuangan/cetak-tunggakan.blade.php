<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat_Tagihan_Mahasiswa</title>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 13px; color: #333; margin: 0; padding: 0; }
        .page {
            padding: 50px;
            page-break-after: always; /* INI KUNCI AGAR CETAK PER LEMBAR */
        }
        .header { text-align: center; border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .title { text-align: center; font-size: 16px; font-weight: bold; text-decoration: underline; margin-bottom: 30px; }
        .info-table td { padding: 3px 0; }
        .main-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .main-table th, .main-table td { border: 1px solid #000; padding: 10px; text-align: left; }
        .main-table th { background-color: #f2f2f2; }
        .footer { margin-top: 50px; float: right; width: 250px; text-align: center; }
        .stamp { color: #ccc; border: 2px solid #ccc; padding: 5px; display: inline-block; transform: rotate(-10deg); font-weight: bold; }
        
        @media print {
            .btn-print { display: none; }
        }
        .btn-print {
            background: #d32f2f; color: white; padding: 10px 20px; border: none; cursor: pointer;
            position: fixed; top: 20px; right: 20px; font-weight: bold; border-radius: 5px;
        }
    </style>
</head>
<body>

    <button onclick="window.print()" class="btn-print">KLIK UNTUK CETAK SEMUA</button>

    @foreach($daftar_tunggakan as $mhs)
    <div class="page">
        <div class="header">
            <h1 style="margin:0">KAMPUS UNIVERSITAS TEKNOLOGI</h1>
            <p style="margin:0">Bagian Administrasi Keuangan - Jl. Pendidikan No. 45</p>
        </div>

        <div class="title">SURAT PEMBERITAHUAN TUNGGAKAN</div>

        <p>Kepada Yth,<br>Orang Tua / Wali dari <strong>{{ $mhs->nama_lengkap }}</strong></p>
        
        <table class="info-table">
            <tr>
                <td width="120">NIM</td>
                <td>: {{ $mhs->nim }}</td>
            </tr>
            <tr>
                <td>Program Studi</td>
                <td>: {{ $mhs->prodi->nama_prodi }}</td>
            </tr>
            <tr>
                <td>Periode Tagihan</td>
                <td>: {{ $periode->tahun_ajaran }} (Semester Kampus {{ $periode->semester }})</td>
            </tr>
        </table>

        <p>Berdasarkan catatan sistem kami, saat ini Saudara/i memiliki rincian kewajiban pembayaran yang belum diselesaikan sebagai berikut:</p>

        <table class="main-table">
            <thead>
                <tr>
                    <th width="30">No</th>
                    <th>Komponen Biaya / Cakupan</th>
                    <th style="text-align: right">Nominal</th>
                </tr>
            </thead>
<tbody>
    @php $total_bersih = 0; @endphp
    @foreach($mhs->tagihan as $index => $t)
    <tr>
        <td align="center">{{ $index + 1 }}</td>
        <td>
            {{ $t->kategori->nama_kategori }}
            <br><small>{{ $t->cakupan_tagihan }}</small>
            @if($t->potongan > 0)
                <br><small style="color: blue;">* Potongan: {{ $t->keterangan_potongan }}</small>
            @endif
        </td>
        <td align="right">
            @php $subtotal = $t->sisa_nominal ?? $t->total_harus_bayar; @endphp
            Rp {{ number_format($subtotal) }}
            <br><small>Sudah dibayar: Rp {{ number_format($t->total_dibayar ?? 0) }}</small>
        </td>
    </tr>
    @php $total_bersih += $subtotal; @endphp
    @endforeach
</tbody>
<tfoot>
    <tr style="font-weight: bold; background-color: #eee;">
        <td colspan="2" align="center">TOTAL YANG HARUS DIBAYAR</td>
        <td align="right">Rp {{ number_format($total_bersih) }}</td>
    </tr>
</tfoot>
        </table>

        <p>Mohon segera melakukan pembayaran agar aktivitas akademik (KRS/KHS) tidak terhambat. Jika pembayaran telah dilakukan, mohon abaikan surat ini.</p>

        <div class="footer">
            <p>Indramayu, {{ date('d F Y') }}</p>
            <p>Kepala Bagian Keuangan,</p>
            <br><br><br>
            <p><strong>( ____________________ )</strong></p>
        </div>
        <div style="clear: both;"></div>
    </div>
    @endforeach

</body>
</html>
