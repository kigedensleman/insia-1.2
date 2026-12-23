<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white p-6 shadow-xl sm:rounded-lg">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-6">
                <div>
                    <h2 class="text-2xl font-black text-gray-800">LAPORAN GLOBAL KEUANGAN</h2>
                    <p class="text-xs text-gray-500">Semua laporan tagihan, pembayaran mahasiswa, dan kas umum dalam satu halaman.</p>
                </div>
                <a href="{{ route('keuangan.laporan-global.cetak', [
                    'jenis_laporan' => $jenis_laporan,
                    'periode_id' => $periode_id,
                    'angkatan' => $angkatan,
                    'program_studi_id' => $program_studi_id,
                    'status_tagihan' => $status_tagihan,
                    'sumber_kas' => $sumber_kas,
                    'jenis_kas' => $jenis_kas,
                    'tanggal_mulai' => $tanggal_mulai,
                    'tanggal_selesai' => $tanggal_selesai,
                    'cari' => $cari,
                ]) }}" target="_blank" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-xs font-bold">CETAK LAPORAN TERFILTER</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 bg-gray-50 border rounded-xl p-4">
                <div>
                    <label class="block text-[10px] font-bold uppercase text-gray-500">Jenis Laporan</label>
                    <select wire:model.live="jenis_laporan" class="w-full rounded border-gray-300 text-sm">
                        <option value="semua">Semua Laporan</option>
                        <option value="tagihan">Tagihan & Tunggakan</option>
                        <option value="pembayaran">Pembayaran Mahasiswa</option>
                        <option value="kas">Kas Umum</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-gray-500">Periode Kampus</label>
                    <select wire:model.live="periode_id" class="w-full rounded border-gray-300 text-sm">
                        <option value="semua">Semua Periode</option>
                        @foreach($daftar_periode as $periode)
                            <option value="{{ $periode->id }}">{{ $periode->tahun_ajaran }} - {{ $periode->semester }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-gray-500">Angkatan</label>
                    <select wire:model.live="angkatan" class="w-full rounded border-gray-300 text-sm">
                        <option value="semua">Semua Angkatan</option>
                        @foreach($daftar_angkatan as $tahun)
                            <option value="{{ $tahun }}">{{ $tahun }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-gray-500">Program Studi</label>
                    <select wire:model.live="program_studi_id" class="w-full rounded border-gray-300 text-sm">
                        <option value="semua">Semua Program Studi</option>
                        @foreach($daftar_prodi as $prodi)
                            <option value="{{ $prodi->id }}">{{ $prodi->nama_prodi }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-gray-500">Status Tagihan</label>
                    <select wire:model.live="status_tagihan" class="w-full rounded border-gray-300 text-sm">
                        <option value="semua">Semua Status</option>
                        <option value="belum_bayar">Belum Bayar</option>
                        <option value="sebagian">Sebagian</option>
                        <option value="lunas">Lunas</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-gray-500">Sumber Kas</label>
                    <select wire:model.live="sumber_kas" class="w-full rounded border-gray-300 text-sm">
                        <option value="semua">Semua Sumber</option>
                        <option value="manual">Manual Kas Umum</option>
                        <option value="pembayaran_mahasiswa">Pembayaran Mahasiswa</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-gray-500">Jenis Kas</label>
                    <select wire:model.live="jenis_kas" class="w-full rounded border-gray-300 text-sm">
                        <option value="semua">Pemasukan & Pengeluaran</option>
                        <option value="masuk">Pemasukan</option>
                        <option value="keluar">Pengeluaran</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-gray-500">Cari Mahasiswa/Keterangan</label>
                    <input wire:model.live="cari" type="text" class="w-full rounded border-gray-300 text-sm" placeholder="Nama, NIM, atau keterangan">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-gray-500">Tanggal Mulai</label>
                    <input wire:model.live="tanggal_mulai" type="date" class="w-full rounded border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-gray-500">Tanggal Selesai</label>
                    <input wire:model.live="tanggal_selesai" type="date" class="w-full rounded border-gray-300 text-sm">
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4"><p class="text-xs font-bold text-blue-600">Total Kewajiban</p><p class="text-xl font-black">Rp {{ number_format($ringkasan['total_kewajiban']) }}</p><p class="text-[10px]">{{ $ringkasan['jumlah_tagihan'] }} tagihan</p></div>
            <div class="bg-green-50 border border-green-200 rounded-xl p-4"><p class="text-xs font-bold text-green-600">Total Pembayaran</p><p class="text-xl font-black text-green-700">Rp {{ number_format($ringkasan['total_dibayar']) }}</p><p class="text-[10px]">{{ $ringkasan['jumlah_pembayaran'] }} transaksi</p></div>
            <div class="bg-red-50 border border-red-200 rounded-xl p-4"><p class="text-xs font-bold text-red-600">Total Tunggakan</p><p class="text-xl font-black text-red-700">Rp {{ number_format($ringkasan['total_tunggakan']) }}</p></div>
            <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4"><p class="text-xs font-bold text-indigo-600">Saldo Kas</p><p class="text-xl font-black text-indigo-700">Rp {{ number_format($ringkasan['saldo_kas']) }}</p><p class="text-[10px]">Masuk Rp {{ number_format($ringkasan['kas_masuk']) }} · Keluar Rp {{ number_format($ringkasan['kas_keluar']) }}</p></div>
        </div>

        @if($jenis_laporan === 'semua' || $jenis_laporan === 'tagihan')
        <div class="bg-white p-6 shadow sm:rounded-lg overflow-x-auto">
            <h3 class="font-black text-lg mb-4">TAGIHAN DAN TUNGGAKAN</h3>
            <table class="w-full text-sm border">
                <thead class="bg-red-700 text-white"><tr><th class="p-2 border">Mahasiswa</th><th class="p-2 border">Komponen</th><th class="p-2 border">Cakupan</th><th class="p-2 border text-right">Kewajiban</th><th class="p-2 border text-right">Dibayar</th><th class="p-2 border text-right">Sisa</th><th class="p-2 border">Status</th></tr></thead>
                <tbody>
                @forelse($tagihan as $item)
                    <tr><td class="p-2 border">{{ $item->mahasiswa?->nama_lengkap }}<br><small>{{ $item->mahasiswa?->nim ?: '-' }}</small></td><td class="p-2 border">{{ $item->kategori?->nama_kategori }}</td><td class="p-2 border text-xs">{{ $item->cakupan_tagihan }}</td><td class="p-2 border text-right">Rp {{ number_format($item->total_harus_bayar) }}</td><td class="p-2 border text-right text-green-600">Rp {{ number_format($item->total_dibayar) }}</td><td class="p-2 border text-right text-red-600">Rp {{ number_format($item->sisa_nominal) }}</td><td class="p-2 border uppercase text-xs">{{ str_replace('_', ' ', $item->status) }}</td></tr>
                @empty <tr><td colspan="7" class="p-5 text-center text-gray-400">Tidak ada data.</td></tr> @endforelse
                </tbody>
            </table>
        </div>
        @endif

        @if($jenis_laporan === 'semua' || $jenis_laporan === 'pembayaran')
        <div class="bg-white p-6 shadow sm:rounded-lg overflow-x-auto">
            <h3 class="font-black text-lg mb-4">RIWAYAT PEMBAYARAN MAHASISWA</h3>
            <table class="w-full text-sm border"><thead class="bg-green-700 text-white"><tr><th class="p-2 border">Tanggal</th><th class="p-2 border">Mahasiswa</th><th class="p-2 border">Komponen</th><th class="p-2 border">Cakupan</th><th class="p-2 border text-right">Nominal</th><th class="p-2 border">Metode</th></tr></thead><tbody>
                @forelse($pembayaran as $payment)<tr><td class="p-2 border">{{ $payment->tanggal_bayar?->format('d/m/Y H:i') }}</td><td class="p-2 border">{{ $payment->tagihan?->mahasiswa?->nama_lengkap }}<br><small>{{ $payment->tagihan?->mahasiswa?->nim ?: '-' }}</small></td><td class="p-2 border">{{ $payment->tagihan?->kategori?->nama_kategori }}</td><td class="p-2 border text-xs">{{ $payment->tagihan?->cakupan_tagihan }}</td><td class="p-2 border text-right font-bold text-green-600">Rp {{ number_format($payment->nominal) }}</td><td class="p-2 border">{{ $payment->metode }}</td></tr>@empty<tr><td colspan="6" class="p-5 text-center text-gray-400">Tidak ada data.</td></tr>@endforelse
            </tbody></table>
        </div>
        @endif

        @if($jenis_laporan === 'semua' || $jenis_laporan === 'kas')
        <div class="bg-white p-6 shadow sm:rounded-lg overflow-x-auto">
            <h3 class="font-black text-lg mb-4">RIWAYAT KAS UMUM</h3>
            <table class="w-full text-sm border"><thead class="bg-indigo-700 text-white"><tr><th class="p-2 border">Tanggal</th><th class="p-2 border">Keterangan</th><th class="p-2 border">Kategori</th><th class="p-2 border">Sumber</th><th class="p-2 border text-right">Nominal</th></tr></thead><tbody>
                @forelse($kas as $item)<tr class="{{ $item->status === 'dikoreksi' ? 'text-slate-400' : '' }}"><td class="p-2 border">{{ $item->tanggal?->format('d/m/Y') }}</td><td class="p-2 border">{{ $item->keterangan }} @if($item->status === 'dikoreksi')<span class="rounded bg-red-100 px-2 py-1 text-[9px] font-bold text-red-700">Dikoreksi · dikecualikan dari saldo</span>@endif</td><td class="p-2 border">{{ $item->kategori_relasi?->nama_kategori ?? $item->kategori }}</td><td class="p-2 border">{{ $item->sumber_transaksi }}</td><td class="p-2 border text-right font-bold {{ $item->jenis === 'masuk' ? 'text-green-600' : 'text-red-600' }}">{{ $item->jenis === 'masuk' ? '+' : '-' }} Rp {{ number_format($item->nominal) }}</td></tr>@empty<tr><td colspan="5" class="p-5 text-center text-gray-400">Tidak ada data.</td></tr>@endforelse
            </tbody></table>
        </div>
        @endif
    </div>
</div>
