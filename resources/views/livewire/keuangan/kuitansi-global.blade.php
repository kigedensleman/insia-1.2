<div class="min-h-screen bg-slate-50 py-6 sm:py-8">
    <main class="mx-auto max-w-6xl space-y-5 px-3 sm:px-6 lg:px-8">
        <section class="flex flex-col gap-4 rounded-2xl bg-gradient-to-r from-indigo-800 to-blue-700 p-5 text-white shadow sm:flex-row sm:items-center sm:justify-between sm:p-7">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-200">Kasir & Keuangan</p>
                <h1 class="mt-1 text-2xl font-black">Kuitansi Pembayaran Global</h1>
                <p class="mt-2 text-sm text-indigo-100">Semua pembayaran mahasiswa yang tercatat, dengan opsi cetak dan berbagi tautan kuitansi.</p>
            </div>
            <a href="{{ route('keuangan.riwayat-pembayaran') }}" class="inline-flex min-h-10 shrink-0 items-center justify-center rounded-xl bg-white/15 px-4 py-2 text-sm font-bold text-white hover:bg-white/25">← Riwayat Pembayaran</a>
        </section>

        <section class="grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-4">
            <div class="sm:col-span-2">
                <label for="cari-kuitansi-global" class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-500">Cari mahasiswa / prodi / tagihan / nomor kuitansi</label>
                <input id="cari-kuitansi-global" type="search" wire:model.live.debounce.300ms="cari" placeholder="Nama, NIM, program studi, atau ID pembayaran..." class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
                <label for="tanggal-mulai-kuitansi" class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-500">Dari tanggal</label>
                <input id="tanggal-mulai-kuitansi" type="date" wire:model.live="tanggal_mulai" class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
                <label for="tanggal-selesai-kuitansi" class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-500">Sampai tanggal</label>
                <input id="tanggal-selesai-kuitansi" type="date" wire:model.live="tanggal_selesai" class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
        </section>

        <section class="space-y-3">
            @forelse($pembayaran as $item)
                @php
                    $tautanKuitansi = \Illuminate\Support\Facades\URL::temporarySignedRoute('kuitansi.bagikan', now()->addDays(30), ['id' => $item->id]);
                    $pesanBagikan = 'Kuitansi pembayaran ' . ($item->tagihan?->mahasiswa?->nama_lengkap ?? 'mahasiswa') . ' sebesar Rp ' . number_format($item->nominal, 0, ',', '.') . ': ' . $tautanKuitansi;
                @endphp
                <article wire:key="kuitansi-global-{{ $item->id }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="font-black text-slate-900">{{ $item->tagihan?->mahasiswa?->nama_lengkap ?? 'Data mahasiswa tidak tersedia' }}</h2>
                                <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-bold uppercase text-emerald-800">Tercatat</span>
                            </div>
                            <p class="mt-1 text-xs text-slate-500">NIM {{ $item->tagihan?->mahasiswa?->nim ?: '-' }} · {{ $item->tagihan?->mahasiswa?->prodi?->nama_prodi ?? 'Prodi tidak tersedia' }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $item->tagihan?->kategori?->nama_kategori ?? 'Tagihan' }} · {{ $item->tagihan?->cakupan_tagihan ?? '-' }} · {{ $item->tanggal_bayar?->format('d/m/Y H:i') }} · #PAY-{{ $item->id }}</p>
                        </div>
                        <div class="flex flex-col gap-3 sm:items-end">
                            <p class="text-xl font-black text-slate-900">Rp {{ number_format($item->nominal, 0, ',', '.') }}</p>
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('keuangan.pembayaran.cetak', $item->id) }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-lg bg-indigo-700 px-3 py-2 text-xs font-bold text-white hover:bg-indigo-800">Cetak kuitansi</a>
                                <a href="https://wa.me/?text={{ urlencode($pesanBagikan) }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-3 py-2 text-xs font-bold text-white hover:bg-emerald-700">Bagikan via WhatsApp</a>
                                <button type="button" data-copy-url="{{ $tautanKuitansi }}" onclick="navigator.clipboard.writeText(this.dataset.copyUrl).then(() => alert('Tautan kuitansi berhasil disalin.')).catch(() => prompt('Salin tautan kuitansi ini:', this.dataset.copyUrl))" class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">Salin tautan</button>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">Tidak ada pembayaran yang cocok dengan filter ini.</div>
            @endforelse
        </section>

        <div class="rounded-xl bg-white p-3 shadow-sm">{{ $pembayaran->links() }}</div>
    </main>
</div>
