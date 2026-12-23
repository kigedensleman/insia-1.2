<div class="min-h-screen bg-slate-50 py-8">
    <main class="mx-auto max-w-6xl space-y-5 px-4 sm:px-6 lg:px-8">
        <section class="rounded-2xl bg-gradient-to-r from-slate-900 to-indigo-900 p-5 text-white shadow sm:p-7">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-200">Kontrol Keuangan</p>
            <h1 class="mt-1 text-2xl font-black">Permintaan Pembatalan Pembayaran</h1>
            <p class="mt-2 max-w-3xl text-sm leading-6 text-indigo-100">Pilih penyelesaian sesuai kejadian sebenarnya agar koreksi tagihan dan catatan BKU tidak menyesatkan.</p>
        </section>

        @if(session()->has('pesan'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">{{ session('pesan') }}</div>
        @endif
        @if(session()->has('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-800">{{ session('error') }}</div>
        @endif

        <section class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm leading-6 text-amber-950">
            <strong>Tentukan hasil sebenarnya:</strong> alihkan alokasi jika uang diterima tetapi masuk ke tagihan yang salah; catat pengeluaran hanya jika uang benar-benar dikembalikan; atau tandai sebagai salah catat bila uang tidak pernah diterima.
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap gap-2 border-b border-slate-100 p-4">
                @foreach(['menunggu' => 'Menunggu Persetujuan', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'semua' => 'Semua'] as $nilai => $label)
                    <button wire:click="$set('status_filter', '{{ $nilai }}')" class="rounded-full px-4 py-2 text-sm font-bold transition {{ $status_filter === $nilai ? 'bg-indigo-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">{{ $label }}</button>
                @endforeach
            </div>

            <div class="space-y-4 p-4 sm:p-5">
                @forelse($permintaan as $item)
                    @php
                        $nominalTransaksi = $item->pembayaran->sum('nominal');
                        $mahasiswaTransaksi = $item->pembayaran->first()?->tagihan?->mahasiswa;
                    @endphp
                    <article wire:key="permintaan-pembatalan-{{ $item->id }}" class="rounded-2xl border border-slate-200 p-4 sm:p-5">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="font-black text-slate-900">{{ $mahasiswaTransaksi?->nama_lengkap ?? 'Data mahasiswa tidak tersedia' }}</h2>
                                    @if($item->status === 'menunggu')
                                        <span class="rounded-full bg-amber-100 px-2.5 py-1 text-[10px] font-bold uppercase text-amber-800">Menunggu</span>
                                    @elseif($item->status === 'disetujui')
                                        <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-bold uppercase text-emerald-800">Disetujui</span>
                                    @else
                                        <span class="rounded-full bg-red-100 px-2.5 py-1 text-[10px] font-bold uppercase text-red-800">Ditolak</span>
                                    @endif
                                </div>
                                <p class="mt-1 text-xs text-slate-500">NIM {{ $mahasiswaTransaksi?->nim ?: '-' }} · Diajukan {{ $item->diajukan_pada?->format('d/m/Y H:i') }} oleh {{ $item->pengaju?->name ?? 'akun yang dihapus' }}</p>
                            </div>
                            <div class="sm:text-right"><p class="text-xs font-bold uppercase text-slate-500">{{ $item->pembayaran->count() }} pembayaran terkait</p><p class="mt-1 text-xl font-black text-slate-900">Rp {{ number_format($nominalTransaksi) }}</p></div>
                        </div>

                        <div class="mt-4 rounded-xl bg-slate-50 p-3 text-sm text-slate-700"><strong>Alasan pembatalan:</strong> {{ $item->alasan }}</div>

                        <div class="mt-3 space-y-2">
                            @foreach($item->pembayaran as $pembayaran)
                                <div class="flex flex-col justify-between gap-1 rounded-xl border border-slate-100 px-3 py-2 text-xs sm:flex-row sm:items-center">
                                    <span class="font-semibold text-slate-700">#PAY-{{ $pembayaran->id }} · {{ $pembayaran->tagihan?->kategori?->nama_kategori ?? 'Tagihan' }} · {{ $pembayaran->tanggal_bayar?->format('d/m/Y H:i') }}</span>
                                    <span class="font-black text-slate-900">Rp {{ number_format($pembayaran->nominal) }}</span>
                                </div>
                            @endforeach
                        </div>

                        @if($item->status === 'menunggu')
                            <div class="mt-4 border-t border-slate-100 pt-4">
                                @if((int) $item->diajukan_oleh === (int) auth()->id())
                                    <p class="text-sm font-semibold text-amber-800">Anda mengajukan permintaan ini. Persetujuan atau penolakan harus dilakukan admin/keuangan lain.</p>
                                @else
                                    <div class="space-y-4">
                                        <div>
                                            <label for="jenis-penyelesaian-{{ $item->id }}" class="mb-1 block text-xs font-bold uppercase text-slate-600">Cara penyelesaian</label>
                                            <select id="jenis-penyelesaian-{{ $item->id }}" wire:model.live="jenis_penyelesaian.{{ $item->id }}" class="w-full rounded-xl border-slate-300 text-sm">
                                                <option value="">Pilih sesuai kejadian sebenarnya</option>
                                                <option value="koreksi_alokasi">Uang diterima, koreksi alokasi tagihan</option>
                                                <option value="pengembalian">Uang benar-benar dikembalikan</option>
                                                <option value="salah_catat">Salah catat/duplikat, uang tidak pernah diterima</option>
                                            </select>
                                        </div>

                                        @if(($jenis_penyelesaian[$item->id] ?? '') === 'koreksi_alokasi')
                                            <div class="space-y-3 rounded-xl border border-indigo-200 bg-indigo-50 p-3">
                                                <p class="text-xs leading-5 text-indigo-900">Pilih tagihan tujuan untuk setiap pembayaran. Catatan kas penerimaan yang sama dialihkan; tidak dibuat pengeluaran atau penerimaan kas baru.</p>
                                                @foreach($item->pembayaran as $pembayaran)
                                                    <div class="rounded-lg bg-white p-3">
                                                        <p class="mb-2 text-xs font-bold text-slate-700">#PAY-{{ $pembayaran->id }} · {{ $pembayaran->tagihan?->mahasiswa?->nama_lengkap }} · Rp {{ number_format($pembayaran->nominal, 0, ',', '.') }}</p>
                                                        <input type="search" wire:model.live.debounce.300ms="cari_target.{{ $pembayaran->id }}" placeholder="Cari mahasiswa, NIM, komponen, atau ID tagihan tujuan..." class="mb-2 w-full rounded-lg border-slate-300 text-xs">
                                                        <select wire:model="target_tagihan.{{ $pembayaran->id }}" class="w-full rounded-lg border-slate-300 text-xs">
                                                            <option value="">Pilih tagihan tujuan</option>
                                                            @foreach(($pilihanTarget[$pembayaran->id] ?? collect()) as $opsi)
                                                                <option value="{{ $opsi->id }}">#{{ $opsi->id }} · {{ $opsi->mahasiswa?->nama_lengkap }} ({{ $opsi->mahasiswa?->nim ?: '-' }}) · {{ $opsi->kategori?->nama_kategori }} · Sisa Rp {{ number_format($opsi->sisa_nominal, 0, ',', '.') }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('target_tagihan.'.$pembayaran->id)<p class="mt-1 text-xs font-bold text-red-600">Pilih tagihan tujuan.</p>@enderror
                                                    </div>
                                                @endforeach
                                            </div>
                                        @elseif(($jenis_penyelesaian[$item->id] ?? '') === 'pengembalian')
                                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                                <div>
                                                    <label for="tanggal-pengembalian-{{ $item->id }}" class="mb-1 block text-xs font-bold uppercase text-slate-500">Tanggal uang dikembalikan</label>
                                                    <input id="tanggal-pengembalian-{{ $item->id }}" type="date" wire:model="tanggal_pengembalian.{{ $item->id }}" class="w-full rounded-xl border-slate-300 text-sm">
                                                    @error('tanggal_pengembalian.'.$item->id)<p class="text-xs font-bold text-red-600">Tanggal pengembalian wajib diisi.</p>@enderror
                                                </div>
                                                <p class="self-end rounded-xl bg-amber-50 p-3 text-xs leading-5 text-amber-900">Pilihan ini membuat transaksi keluar di BKU sebesar nominal pembayaran. Gunakan hanya jika pengembalian uang benar-benar dilakukan.</p>
                                            </div>
                                        @elseif(($jenis_penyelesaian[$item->id] ?? '') === 'salah_catat')
                                            <p class="rounded-xl bg-red-50 p-3 text-xs leading-5 text-red-900">Pembayaran dibatalkan dan catatan kas asal ditandai dikoreksi agar tidak masuk perhitungan BKU. Gunakan hanya jika uang memang tidak pernah diterima.</p>
                                        @endif

                                        <div>
                                            <label for="catatan-pemrosesan-{{ $item->id }}" class="mb-1 block text-xs font-bold uppercase text-slate-500">Catatan penyelesaian (wajib, minimal 8 karakter)</label>
                                            <textarea id="catatan-pemrosesan-{{ $item->id }}" wire:model="catatan_pemrosesan.{{ $item->id }}" rows="2" maxlength="1000" class="w-full rounded-xl border-slate-300 text-sm" placeholder="Jelaskan tindakan dan bukti pendukungnya."></textarea>
                                            @error('catatan_pemrosesan.'.$item->id)<p class="mt-1 text-xs font-bold text-red-600">Catatan wajib diisi minimal 8 karakter.</p>@enderror
                                        </div>

                                        <button wire:click="setujui({{ $item->id }})" wire:confirm="Setujui penyelesaian sesuai pilihan dan catatan ini? Perubahan tagihan/kas akan dicatat untuk audit." class="min-h-10 rounded-xl bg-emerald-700 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-800">Setujui Penyelesaian</button>

                                        <div class="border-t border-slate-100 pt-3">
                                            <label for="catatan-penolakan-{{ $item->id }}" class="mb-1 block text-xs font-bold uppercase text-slate-500">Catatan jika ditolak</label>
                                            <textarea id="catatan-penolakan-{{ $item->id }}" wire:model="catatan_penolakan" rows="2" maxlength="1000" class="w-full rounded-xl border-slate-300 text-sm" placeholder="Jelaskan alasan penolakan (minimal 5 karakter)"></textarea>
                                            @error('catatan_penolakan')<p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>@enderror
                                            <button wire:click="tolak({{ $item->id }})" wire:confirm="Tolak permintaan pembatalan ini?" class="mt-2 min-h-10 rounded-xl border border-red-200 bg-white px-4 py-2 text-sm font-bold text-red-700 hover:bg-red-50">Tolak Permintaan</button>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="mt-4 rounded-xl {{ $item->status === 'disetujui' ? 'bg-emerald-50 text-emerald-900' : 'bg-red-50 text-red-900' }} p-3 text-xs">
                                @if($item->cara_pemrosesan === 'admin_langsung')
                                    <strong>Dibatalkan langsung oleh admin</strong> {{ $item->diputuskan_pada?->format('d/m/Y H:i') }} oleh {{ $item->pemutus?->name ?? 'akun yang dihapus' }}.
                                @else
                                    <strong>{{ ucfirst($item->status) }}</strong> {{ $item->diputuskan_pada?->format('d/m/Y H:i') }} oleh {{ $item->pemutus?->name ?? 'akun yang dihapus' }}.
                                @endif
                                @if($item->jenis_penyelesaian)
                                    <span class="mt-1 block"><strong>Penyelesaian:</strong> {{ ['koreksi_alokasi' => 'Koreksi alokasi tanpa arus kas baru', 'pengembalian' => 'Pengembalian uang nyata', 'salah_catat' => 'Salah catat/duplikat'][$item->jenis_penyelesaian] ?? $item->jenis_penyelesaian }}@if($item->tanggal_pengembalian) · tanggal {{ $item->tanggal_pengembalian->format('d/m/Y') }}@endif</span>
                                @endif
                                @if($item->catatan_pemrosesan)<span class="mt-1 block"><strong>Catatan penyelesaian:</strong> {{ $item->catatan_pemrosesan }}</span>@endif
                                @if($item->catatan_penolakan)<span class="block mt-1"><strong>Catatan:</strong> {{ $item->catatan_penolakan }}</span>@endif
                            </div>
                        @endif
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 p-10 text-center text-sm text-slate-500">Tidak ada permintaan pada kategori ini.</div>
                @endforelse
                <div>{{ $permintaan->links() }}</div>
            </div>
        </section>
    </main>
</div>
