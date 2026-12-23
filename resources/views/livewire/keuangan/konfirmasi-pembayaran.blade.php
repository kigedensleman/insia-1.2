<div class="min-h-screen bg-slate-50 py-5 sm:py-7">
    <main class="mx-auto max-w-6xl space-y-4 px-3 sm:px-6 lg:px-8">
        <section class="rounded-2xl bg-gradient-to-r from-indigo-800 to-blue-700 p-5 text-white shadow sm:p-7">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-200">Kasir & Keuangan</p>
                    <h1 class="mt-1 text-2xl font-black">Konfirmasi Pembayaran</h1>
                    <p class="mt-1 text-sm text-indigo-100">Periksa bukti dan nominal pembayaran mahasiswa sebelum dicatat.</p>
                </div>
                <div class="inline-flex w-fit items-center gap-2 rounded-xl bg-white/15 px-4 py-2 text-sm font-bold">
                    <span>🔔</span><span>{{ $jumlah_tunggu }} menunggu konfirmasi</span>
                </div>
            </div>
        </section>

        @if(session()->has('pesan'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">{{ session('pesan') }}</div>
        @endif
        @if(session()->has('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-800">{{ session('error') }}</div>
        @endif

        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <label for="cari-konfirmasi" class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-500">Cari mahasiswa</label>
            <input id="cari-konfirmasi" type="search" wire:model.live.debounce.300ms="cari" placeholder="Nama atau NIM mahasiswa..." class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            <p class="mt-2 text-xs text-slate-500">Menampilkan tagihan yang mengirim bukti pembayaran dan menunggu pemeriksaan.</p>
        </section>

        <section class="space-y-3 md:hidden">
            @forelse($daftar_tagihan as $t)
                <article wire:key="konfirmasi-mobile-{{ $t->id }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 p-4 {{ $t->status === 'belum_bayar' ? 'bg-amber-50/70' : 'bg-white' }}">
                        <div class="min-w-0">
                            <h2 class="font-black leading-snug text-slate-900">{{ $t->mahasiswa?->nama_lengkap ?? 'Mahasiswa tidak tersedia' }}</h2>
                            <p class="mt-1 text-xs text-slate-500">NIM {{ $t->mahasiswa?->nim ?: '-' }} · {{ $t->mahasiswa?->prodi?->nama_prodi ?? 'Prodi tidak tersedia' }}</p>
                        </div>
                        <span class="shrink-0 rounded-full bg-amber-100 px-2.5 py-1 text-[10px] font-bold uppercase text-amber-800">Menunggu</span>
                    </div>
                    <div class="space-y-3 p-4">
                        <div>
                            <p class="font-bold text-slate-800">{{ $t->kategori?->nama_kategori ?? 'Komponen tidak tersedia' }}</p>
                            <p class="mt-0.5 text-xs text-indigo-700">{{ $t->cakupan_tagihan }}</p>
                            @if($t->periode)<p class="mt-0.5 text-xs text-slate-500">Periode {{ $t->periode->nama_periode ?? $t->periode->tahun_ajaran ?? '' }}</p>@endif
                        </div>
                        <dl class="grid grid-cols-2 gap-3 rounded-xl bg-slate-50 p-3 text-xs">
                            <div><dt class="text-slate-500">Total kewajiban</dt><dd class="mt-1 font-bold text-slate-800">Rp {{ number_format($t->total_harus_bayar, 0, ',', '.') }}</dd></div>
                            <div><dt class="text-slate-500">Sudah dibayar</dt><dd class="mt-1 font-bold text-emerald-700">Rp {{ number_format($t->total_dibayar, 0, ',', '.') }}</dd></div>
                            <div><dt class="text-slate-500">Sisa kewajiban</dt><dd class="mt-1 font-black text-indigo-700">Rp {{ number_format($t->sisa_nominal, 0, ',', '.') }}</dd></div>
                            <div><dt class="text-slate-500">Pengajuan cicilan</dt><dd class="mt-1 font-bold text-orange-700">{{ $t->nominal_pengajuan ? 'Rp '.number_format($t->nominal_pengajuan, 0, ',', '.') : 'Belum ada' }}</dd></div>
                        </dl>
                        @if($t->tanggal_pengajuan)<p class="text-[11px] text-slate-500">Diajukan {{ $t->tanggal_pengajuan->format('d/m/Y H:i') }}</p>@endif
                        <div class="grid grid-cols-2 gap-2">
                            @if($t->bukti_pembayaran)
                                <a href="{{ route('keuangan.bukti-pembayaran', $t->id) }}" target="_blank" rel="noopener" class="inline-flex min-h-10 items-center justify-center rounded-xl border border-indigo-200 bg-indigo-50 px-3 py-2 text-xs font-bold text-indigo-800 hover:bg-indigo-100">Lihat bukti</a>
                            @else
                                <span class="inline-flex min-h-10 items-center justify-center rounded-xl bg-slate-100 px-3 py-2 text-xs text-slate-500">Bukti tidak tersedia</span>
                            @endif
                            <button wire:click="bukaKonfirmasi({{ $t->id }})" class="min-h-10 rounded-xl bg-indigo-700 px-3 py-2 text-xs font-black text-white hover:bg-indigo-800">Konfirmasi bayar</button>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Tidak ada pembayaran yang menunggu konfirmasi.</div>
            @endforelse
        </section>

        <section class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:block">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left text-sm">
                    <thead class="bg-slate-800 text-[10px] uppercase tracking-widest text-white">
                        <tr>
                            <th class="p-4">Mahasiswa</th><th class="p-4">Rincian Biaya / Cakupan</th><th class="p-4 text-right">Total Kewajiban</th><th class="p-4 text-right">Pengajuan Cicilan</th><th class="p-4 text-right">Sisa Kewajiban</th><th class="p-4 text-center">Bukti</th><th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($daftar_tagihan as $t)
                            <tr wire:key="konfirmasi-desktop-{{ $t->id }}" class="hover:bg-slate-50">
                                <td class="p-4"><span class="font-bold text-slate-900">{{ $t->mahasiswa?->nama_lengkap }}</span><br><span class="text-xs text-slate-500">{{ $t->mahasiswa?->nim ?: '-' }} · {{ $t->mahasiswa?->prodi?->nama_prodi ?? '-' }}</span></td>
                                <td class="p-4"><div class="font-bold text-slate-700">{{ $t->kategori?->nama_kategori }}</div><div class="text-xs text-indigo-700">{{ $t->cakupan_tagihan }}</div><div class="mt-1 text-[10px] text-slate-500">Dibayar Rp {{ number_format($t->total_dibayar, 0, ',', '.') }}</div></td>
                                <td class="p-4 text-right font-bold">Rp {{ number_format($t->total_harus_bayar, 0, ',', '.') }}</td>
                                <td class="p-4 text-right text-orange-700">{{ $t->nominal_pengajuan ? 'Rp '.number_format($t->nominal_pengajuan, 0, ',', '.') : 'Belum ada' }}@if($t->tanggal_pengajuan)<div class="text-[10px] text-slate-400">{{ $t->tanggal_pengajuan->format('d/m/Y H:i') }}</div>@endif</td>
                                <td class="p-4 text-right text-lg font-black text-indigo-700">Rp {{ number_format($t->sisa_nominal, 0, ',', '.') }}</td>
                                <td class="p-4 text-center"><a href="{{ route('keuangan.bukti-pembayaran', $t->id) }}" target="_blank" rel="noopener" class="rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-2 text-[10px] font-bold text-indigo-800">Lihat bukti</a></td>
                                <td class="p-4 text-center"><button wire:click="bukaKonfirmasi({{ $t->id }})" class="rounded-lg bg-indigo-700 px-3 py-2 text-[10px] font-black text-white hover:bg-indigo-800">Konfirmasi Bayar</button></td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="p-10 text-center text-slate-500">Tidak ada pembayaran yang menunggu konfirmasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="rounded-xl bg-white p-3 shadow-sm">{{ $daftar_tagihan->links() }}</div>

        @if($tagihan_konfirmasi)
            <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-950/60 p-0 sm:items-center sm:p-4" wire:keydown.escape="tutupKonfirmasi">
                <section class="max-h-[92dvh] w-full max-w-lg overflow-y-auto rounded-t-2xl bg-white p-4 shadow-2xl sm:rounded-2xl sm:p-6">
                    <div class="mb-4 flex items-start justify-between gap-3 border-b border-slate-100 pb-3">
                        <div><p class="text-xs font-bold uppercase tracking-wider text-indigo-600">Pemeriksaan pembayaran</p><h2 class="mt-1 text-lg font-black text-slate-900">Konfirmasi Pembayaran</h2><p class="mt-1 text-xs text-slate-500">Pastikan bukti dan nominal sudah sesuai.</p></div>
                        <button type="button" wire:click="tutupKonfirmasi" aria-label="Tutup" class="rounded-lg px-2 text-2xl font-bold text-slate-400 hover:bg-slate-100">&times;</button>
                    </div>
                    <div class="space-y-3 rounded-xl bg-slate-50 p-3 text-sm">
                        <div><span class="block text-xs text-slate-500">Mahasiswa</span><strong>{{ $tagihan_konfirmasi->mahasiswa?->nama_lengkap }} · {{ $tagihan_konfirmasi->mahasiswa?->nim ?: '-' }}</strong></div>
                        <div><span class="block text-xs text-slate-500">Tagihan</span><strong>{{ $tagihan_konfirmasi->kategori?->nama_kategori }} · {{ $tagihan_konfirmasi->cakupan_tagihan }}</strong></div>
                        <div class="grid grid-cols-2 gap-2"><div><span class="block text-xs text-slate-500">Total kewajiban</span><strong>Rp {{ number_format($tagihan_konfirmasi->total_harus_bayar, 0, ',', '.') }}</strong></div><div><span class="block text-xs text-slate-500">Sudah dibayar</span><strong class="text-emerald-700">Rp {{ number_format($tagihan_konfirmasi->total_dibayar, 0, ',', '.') }}</strong></div></div>
                        <div><span class="block text-xs text-slate-500">Sisa kewajiban</span><strong class="text-red-700">Rp {{ number_format($tagihan_konfirmasi->sisa_nominal, 0, ',', '.') }}</strong></div>
                        @if($tagihan_konfirmasi->nominal_pengajuan)<div class="rounded-lg bg-orange-100 p-3 text-xs text-orange-900">Nominal pengajuan mahasiswa: <strong>Rp {{ number_format($tagihan_konfirmasi->nominal_pengajuan, 0, ',', '.') }}</strong></div>@endif
                        @if($tagihan_konfirmasi->bukti_pembayaran)<a href="{{ route('keuangan.bukti-pembayaran', $tagihan_konfirmasi->id) }}" target="_blank" rel="noopener" class="inline-flex min-h-10 w-full items-center justify-center rounded-lg border border-indigo-200 bg-white px-3 py-2 text-xs font-bold text-indigo-800">Buka bukti pembayaran</a>@endif
                    </div>
                    <div class="mt-4">
                        <label for="nominal-konfirmasi-{{ $tagihan_konfirmasi->id }}" class="block text-xs font-bold text-slate-600">Nominal yang dicatat</label>
                        <input id="nominal-konfirmasi-{{ $tagihan_konfirmasi->id }}" type="number" min="1" max="{{ $tagihan_konfirmasi->sisa_nominal }}" inputmode="numeric" wire:model="nominal_bayar.{{ $tagihan_konfirmasi->id }}" placeholder="{{ $tagihan_konfirmasi->nominal_pengajuan ? 'Kosongkan untuk memakai pengajuan' : number_format($tagihan_konfirmasi->sisa_nominal, 0, ',', '.') }}" class="mt-1 min-h-11 w-full rounded-xl border-slate-300 text-sm">
                        <p class="mt-1 text-[11px] text-slate-500">Kosongkan untuk memakai nominal pengajuan mahasiswa.</p>
                    </div>
                    <div class="mt-5 grid grid-cols-1 gap-2 sm:grid-cols-2">
                        <button wire:click="prosesBayar({{ $tagihan_konfirmasi->id }}, 'simpan')" wire:confirm="Simpan pembayaran ini tanpa mencetak kuitansi? Uang akan masuk ke BKU." class="min-h-11 rounded-xl bg-indigo-700 px-4 py-3 text-xs font-black text-white hover:bg-indigo-800">Simpan Saja</button>
                        <button wire:click="prosesBayar({{ $tagihan_konfirmasi->id }}, 'cetak')" wire:confirm="Simpan pembayaran ini dan buka kuitansi untuk dicetak? Uang akan masuk ke BKU." class="min-h-11 rounded-xl bg-emerald-700 px-4 py-3 text-xs font-black text-white hover:bg-emerald-800">Simpan & Cetak</button>
                    </div>
                </section>
            </div>
        @endif
    </main>
</div>
