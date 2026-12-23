<div class="min-h-screen bg-slate-50 py-6 sm:py-8">
    <main class="mx-auto max-w-5xl space-y-5 px-3 sm:px-6 lg:px-8">
        <section class="flex flex-col gap-4 rounded-2xl bg-gradient-to-r from-indigo-800 to-blue-700 p-5 text-white shadow sm:flex-row sm:items-center sm:justify-between sm:p-7">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-200">Kasir & Keuangan</p>
                <h1 class="mt-1 text-2xl font-black">Semua Riwayat Pembayaran</h1>
                <p class="mt-2 text-sm text-indigo-100">Cari transaksi mahasiswa, lihat alokasi tagihan, dan ajukan koreksi jika ada kesalahan.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('keuangan.kuitansi-global') }}" class="inline-flex min-h-10 shrink-0 items-center justify-center rounded-xl bg-white/20 px-4 py-2 text-sm font-bold text-white hover:bg-white/30">Kuitansi Global</a>
                <a href="{{ route('keuangan.kasir') }}" class="inline-flex min-h-10 shrink-0 items-center justify-center rounded-xl bg-white/15 px-4 py-2 text-sm font-bold text-white hover:bg-white/25">← Kembali ke Kasir</a>
            </div>
        </section>

        @if(session()->has('pesan'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">{{ session('pesan') }}</div>
        @endif
        @if(session()->has('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-800">{{ session('error') }}</div>
        @endif

        <section class="grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-[1fr_220px]">
            <div>
                <label for="cari-riwayat-pembayaran" class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-500">Cari Riwayat</label>
                <input id="cari-riwayat-pembayaran" type="search" wire:model.live.debounce.300ms="cari" placeholder="Nama, NIM, komponen, keterangan, atau ID transaksi..." class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
                <label for="filter-status-riwayat" class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-500">Status Transaksi</label>
                <select id="filter-status-riwayat" wire:model.live="status_filter" class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="semua">Semua status</option>
                    <option value="tercatat">Tercatat</option>
                    <option value="menunggu_pembatalan">Menunggu pembatalan</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>
            </div>
        </section>

        <section class="space-y-3">
            @forelse($transaksi as $item)
                @php $pembayaranUtama = $item['pembayaran']->first(); @endphp
                <article wire:key="transaksi-riwayat-{{ $item['key'] }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex flex-col gap-3 border-b border-slate-100 bg-white p-4 sm:flex-row sm:items-start sm:justify-between sm:p-5">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="font-black text-slate-900">{{ $item['nama_mahasiswa'] }}</h2>
                                @if($item['status'] === 'tercatat')
                                    <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-bold uppercase text-emerald-800">Tercatat</span>
                                @elseif($item['status'] === 'menunggu_pembatalan')
                                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-[10px] font-bold uppercase text-amber-800">Menunggu persetujuan</span>
                                @else
                                    <span class="rounded-full bg-red-100 px-2.5 py-1 text-[10px] font-bold uppercase text-red-800">Dibatalkan</span>
                                @endif
                            </div>
                            <p class="mt-1 text-xs text-slate-500">NIM {{ $item['nim'] ?: '-' }} · {{ $item['tanggal_bayar']?->format('d/m/Y H:i') }} · {{ $item['pembayaran']->count() }} tagihan</p>
                            <p class="mt-1 text-xs text-slate-500">Dicatat oleh {{ $item['pencatat'] ?? 'akun lama/tidak tersedia' }} · ID transaksi {{ $item['key'] }}</p>
                        </div>
                        <p class="shrink-0 text-xl font-black text-slate-900 sm:text-right">Rp {{ number_format($item['nominal']) }}</p>
                    </div>

                    <div class="divide-y divide-slate-100 px-4 sm:px-5">
                        @foreach($item['pembayaran'] as $pembayaran)
                            <div wire:key="detail-pembayaran-{{ $pembayaran->id }}" class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-slate-800">{{ $pembayaran->tagihan?->kategori?->nama_kategori ?? 'Tagihan tidak tersedia' }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $pembayaran->tagihan?->cakupan_tagihan ?? 'Riwayat tagihan' }} · {{ ucfirst($pembayaran->metode ?? '-') }} · #PAY-{{ $pembayaran->id }}</p>
                                </div>
                                <div class="flex items-center justify-between gap-3 sm:justify-end">
                                    <span class="font-black text-slate-900">Rp {{ number_format($pembayaran->nominal) }}</span>
                                    @if($pembayaran->status !== 'dibatalkan')
                                        <a href="{{ route('keuangan.pembayaran.cetak', $pembayaran->id) }}" target="_blank" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-bold text-indigo-700 hover:bg-indigo-50">Kuitansi</a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($item['permintaan'])
                        <div class="border-t border-slate-100 bg-slate-50 px-4 py-3 text-xs text-slate-600 sm:px-5">
                            <strong>Alasan koreksi:</strong> {{ $item['permintaan']->alasan }}
                            @if($item['permintaan']->cara_pemrosesan === 'admin_langsung')
                                <span class="ml-1 font-bold text-red-700">· Dibatalkan langsung oleh admin</span>
                            @endif
                        </div>
                    @endif

                    @if($item['status'] === 'tercatat')
                        <div class="border-t border-slate-100 p-4 sm:px-5">
                            @if($id_pembatalan === $pembayaranUtama?->id)
                                <div class="space-y-2">
                                    <label for="alasan-riwayat-{{ $pembayaranUtama->id }}" class="block text-xs font-bold uppercase text-slate-600">Alasan pembatalan (wajib, minimal 8 karakter)</label>
                                    <textarea id="alasan-riwayat-{{ $pembayaranUtama->id }}" wire:model="alasan_pembatalan" rows="3" maxlength="1000" class="w-full rounded-xl border-slate-300 text-sm" placeholder="Jelaskan kesalahan dan tindakan koreksi yang akan dilakukan."></textarea>
                                    @error('alasan_pembatalan')<p class="text-xs font-bold text-red-600">{{ $message }}</p>@enderror
                                    <button wire:click="ajukanPembatalan({{ $pembayaranUtama->id }})" wire:confirm="Kirim transaksi ini untuk persetujuan admin/keuangan?" class="w-full rounded-xl bg-amber-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-amber-700 sm:w-auto">Kirim Permintaan Pembatalan</button>
                                    @if(auth()->user()?->peran === 'admin')
                                        <button wire:click="batalkanLangsungOlehAdmin({{ $pembayaranUtama->id }})" wire:confirm="Konfirmasi kedua: admin membatalkan transaksi dan mencatat pengembalian uang sebagai pengeluaran BKU. Gunakan hanya jika uang benar-benar dikembalikan. Lanjutkan?" class="w-full rounded-xl border border-red-300 bg-red-50 px-4 py-2.5 text-sm font-black text-red-800 hover:bg-red-100 sm:ml-2 sm:w-auto">Batalkan & Catat Pengembalian</button>
                                    @endif
                                    <button wire:click="batalAjukanPembatalan" class="ml-2 rounded-xl px-3 py-2.5 text-sm font-bold text-slate-500 hover:bg-slate-100">Batal</button>
                                </div>
                            @else
                                <button wire:click="mulaiAjukanPembatalan({{ $pembayaranUtama->id }})" class="w-full rounded-xl border border-amber-300 bg-amber-50 px-4 py-2.5 text-sm font-bold text-amber-900 hover:bg-amber-100 sm:w-auto">Ajukan Pembatalan</button>
                            @endif
                        </div>
                    @endif
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">Tidak ada transaksi yang cocok dengan pencarian ini.</div>
            @endforelse
        </section>

        <div class="rounded-xl bg-white p-3 shadow-sm">{{ $kelompokPage->links() }}</div>
    </main>
</div>
