<div class="min-h-screen bg-slate-100 pb-8">
    <div class="sticky top-0 z-30 bg-indigo-700 text-white shadow-lg">
        <div class="mx-auto flex max-w-md items-center justify-between px-4 py-4">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-indigo-200">Loket Pembayaran</p>
                <h1 class="text-xl font-black">Kasir</h1>
            </div>
            <a href="{{ route('konfirmasi.index') }}" class="relative rounded-xl bg-white/15 px-3 py-2 text-xs font-bold">
                Konfirmasi
                @if($menunggu->count() > 0)
                    <span class="absolute -right-2 -top-2 inline-flex min-h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] text-white">{{ $menunggu->count() }}</span>
                @endif
            </a>
        </div>
    </div>

    <main class="mx-auto max-w-md space-y-4 px-3 py-4">
        @if(session()->has('pesan'))
            <div class="rounded-2xl border border-green-200 bg-green-50 p-4 text-sm font-bold text-green-800">✅ {{ session('pesan') }}</div>
        @endif

        <section class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
            <div class="mb-3 flex items-center gap-3">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-100 font-black text-indigo-700">1</span>
                <div><h2 class="font-black text-slate-800">Cari Mahasiswa</h2><p class="text-xs text-slate-500">Gunakan nama atau NIM</p></div>
            </div>
            @if($mahasiswa_id)
                <div class="flex items-center justify-between rounded-xl bg-indigo-50 p-3">
                    <div class="min-w-0 pr-3">
                        <p class="text-xs font-bold uppercase text-indigo-500">Mahasiswa terpilih</p>
                        <p class="font-black text-slate-800">{{ $mahasiswaTerpilih?->nama_lengkap ?? $cari_mahasiswa }}</p>
                        <p class="mt-1 text-xs text-slate-500">NIM {{ $mahasiswaTerpilih?->nim ?: '-' }} · Angkatan {{ $mahasiswaTerpilih?->angkatan ?: '-' }}</p>
                        <p class="mt-0.5 text-xs text-slate-500">Prodi {{ $mahasiswaTerpilih?->prodi?->nama_prodi ?? '-' }}</p>
                    </div>
                    <button wire:click="gantiMahasiswa" class="rounded-lg bg-white px-3 py-2 text-xs font-bold text-indigo-700 shadow-sm">Ganti</button>
                </div>
            @else
                <input type="search" wire:model.live="cari_mahasiswa" placeholder="Ketik nama atau NIM..." autocomplete="off" class="w-full rounded-xl border-slate-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @if(strlen($cari_mahasiswa) > 1)
                    <div class="mt-3 space-y-2">
                        @forelse($hasilMahasiswa as $mhs)
                            <button wire:click="pilihMahasiswa({{ $mhs->id_mhs }})" class="flex w-full items-center justify-between rounded-xl border border-slate-200 p-3 text-left transition active:scale-[.98] hover:border-indigo-400 hover:bg-indigo-50">
                                <span><span class="block font-bold text-slate-800">{{ $mhs->nama_lengkap }}</span><span class="mt-1 block text-xs text-slate-500">NIM {{ $mhs->nim ?: '-' }} · Angkatan {{ $mhs->angkatan ?: '-' }}</span><span class="mt-0.5 block text-xs text-slate-500">Prodi {{ $mhs->prodi?->nama_prodi ?? '-' }}</span></span><span class="text-xl text-indigo-600">›</span>
                            </button>
                        @empty
                            <p class="rounded-xl bg-slate-50 p-3 text-center text-sm text-slate-500">Mahasiswa tidak ditemukan.</p>
                        @endforelse
                    </div>
                @endif
            @endif
        </section>

        <section class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200 {{ !$mahasiswa_id ? 'opacity-60' : '' }}">
            <div class="mb-3 flex items-center gap-3"><span class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-100 font-black text-indigo-700">2</span><div><h2 class="font-black text-slate-800">Pilih Tagihan</h2><p class="text-xs text-slate-500">Pilih kewajiban yang akan dibayar</p></div></div>
            @if(!$mahasiswa_id)
                <p class="rounded-xl bg-slate-50 p-3 text-center text-sm text-slate-500">Pilih mahasiswa terlebih dahulu.</p>
            @elseif($tagihan->isEmpty())
                <p class="rounded-xl bg-green-50 p-3 text-center text-sm font-bold text-green-700">Mahasiswa tidak memiliki tunggakan.</p>
            @else
                <div class="space-y-2">
                    @foreach($tagihan as $item)
                        @php $terpilih = in_array($item->id, $tagihan_ids, true); @endphp
                        <button type="button" wire:click="toggleTagihan({{ $item->id }})" aria-pressed="{{ $terpilih ? 'true' : 'false' }}" class="w-full rounded-xl border p-3 text-left transition active:scale-[.98] {{ $terpilih ? 'border-indigo-500 bg-indigo-50 ring-2 ring-indigo-200' : 'border-slate-200 hover:border-indigo-400' }}">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 items-start gap-3">
                                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded border {{ $terpilih ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 bg-white text-transparent' }}"><svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.415l-7 7a1 1 0 0 1-1.42 0l-3-3a1 1 0 1 1 1.414-1.414L9 11.586l6.296-6.29a1 1 0 0 1 1.408-.006Z" clip-rule="evenodd"/></svg></span>
                                    <span><span class="block font-black text-slate-800">{{ $item->kategori?->nama_kategori }}</span><span class="mt-1 block text-[11px] leading-4 text-indigo-600">{{ $item->cakupan_tagihan }}</span></span>
                                </div>
                                <span class="shrink-0 text-right"><span class="block text-[10px] uppercase text-slate-400">Sisa</span><span class="block font-black text-red-600">Rp {{ number_format($item->sisa_nominal) }}</span></span>
                            </div>
                        </button>
                    @endforeach
                </div>
                @error('tagihan_ids')<p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>@enderror
                @if(count($tagihan_ids) > 0)
                    <div class="mt-3 rounded-xl bg-indigo-50 p-3 text-sm text-indigo-900">
                        <div class="flex justify-between gap-2"><span>{{ count($tagihan_ids) }} tagihan dipilih</span><strong>Rp {{ number_format($totalSisaTerpilih) }}</strong></div>
                        <p class="mt-1 text-[11px] leading-4 text-indigo-700">Nominal pembayaran akan dialokasikan sesuai urutan tagihan yang dipilih.</p>
                    </div>
                @endif
            @endif
        </section>

        @if(count($tagihan_ids) > 0)
            <section class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
                <div class="mb-3 flex items-center gap-3"><span class="flex h-8 w-8 items-center justify-center rounded-full bg-green-100 font-black text-green-700">3</span><div><h2 class="font-black text-slate-800">Input Pembayaran</h2><p class="text-xs text-slate-500">Periksa kembali sebelum menyimpan {{ count($tagihan_ids) }} tagihan</p></div></div>
                <div class="space-y-3">
                    <div><label class="mb-1 block text-xs font-bold uppercase text-slate-500">Nominal Bayar</label><input type="number" min="1" wire:model="nominal_bayar" class="w-full rounded-xl border-slate-300 px-4 py-3 text-lg font-black text-indigo-700 focus:border-indigo-500 focus:ring-indigo-500">@error('nominal_bayar')<p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>@enderror</div>
                    <div><label class="mb-1 block text-xs font-bold uppercase text-slate-500">Tanggal Pembayaran</label><input type="date" wire:model="tanggal_bayar" class="w-full rounded-xl border-slate-300 px-4 py-3 focus:border-indigo-500 focus:ring-indigo-500">@error('tanggal_bayar')<p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p>@enderror</div>
                    <div><label class="mb-1 block text-xs font-bold uppercase text-slate-500">Metode Pembayaran</label><select wire:model="metode" class="w-full rounded-xl border-slate-300 px-4 py-3 focus:border-indigo-500 focus:ring-indigo-500"><option value="tunai">Tunai</option><option value="transfer">Transfer</option><option value="qris">QRIS</option><option value="debit">Debit</option></select></div>
                    <div><label class="mb-1 block text-xs font-bold uppercase text-slate-500">Keterangan <span class="font-normal normal-case">(opsional)</span></label><input type="text" wire:model="keterangan" placeholder="Contoh: pembayaran loket" class="w-full rounded-xl border-slate-300 px-4 py-3 focus:border-indigo-500 focus:ring-indigo-500"></div>
                </div>
                <div class="mt-5 grid grid-cols-1 gap-2">
                    <button wire:click="bayar('simpan')" wire:loading.attr="disabled" class="rounded-xl bg-indigo-600 px-4 py-3 font-black text-white shadow-sm transition active:scale-[.98] disabled:bg-slate-400">Simpan Pembayaran</button>
                    @if(count($tagihan_ids) === 1)
                        <button wire:click="bayar('cetak')" wire:loading.attr="disabled" class="rounded-xl border border-indigo-600 bg-white px-4 py-3 font-black text-indigo-700 transition active:scale-[.98] disabled:text-slate-400">Simpan & Cetak Kuitansi</button>
                    @else
                        <p class="text-center text-xs text-slate-500">Untuk mencetak kuitansi, pilih satu tagihan saja.</p>
                    @endif
                </div>
            </section>
        @endif

        <section class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
            <div class="mb-3 flex items-start justify-between gap-3">
                <div><h2 class="font-black text-slate-800">Riwayat Pembayaran & Koreksi</h2><p class="mt-1 text-xs leading-5 text-slate-500">Transaksi terbaru. Untuk mencari transaksi yang lebih lama, buka seluruh riwayat.</p></div>
                <a href="{{ route('keuangan.riwayat-pembayaran') }}" class="shrink-0 rounded-lg bg-indigo-50 px-3 py-2 text-xs font-bold text-indigo-700 hover:bg-indigo-100">Semua riwayat</a>
            </div>
            <div class="space-y-3">
                @forelse($pembayaranTerbaru as $transaksi)
                    <article wire:key="riwayat-kasir-{{ $transaksi['id'] }}" class="rounded-xl border border-slate-200 p-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-slate-800">{{ $transaksi['nama_mahasiswa'] }}</p>
                                <p class="mt-1 text-[11px] text-slate-500">NIM {{ $transaksi['nim'] ?: '-' }} · {{ $transaksi['tanggal_bayar']?->format('d/m/Y H:i') }}</p>
                                <p class="mt-1 text-[11px] text-slate-500">{{ $transaksi['pembayaran']->count() }} tagihan · dicatat oleh {{ $transaksi['pembayaran']->first()->pencatat?->name ?? 'akun lama/tidak tersedia' }}</p>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="text-sm font-black text-slate-900">Rp {{ number_format($transaksi['nominal']) }}</p>
                                @if($transaksi['status'] === 'tercatat')
                                    <span class="mt-1 inline-block rounded-full bg-emerald-100 px-2 py-0.5 text-[9px] font-bold uppercase text-emerald-800">Tercatat</span>
                                @elseif($transaksi['status'] === 'menunggu_pembatalan')
                                    <span class="mt-1 inline-block rounded-full bg-amber-100 px-2 py-0.5 text-[9px] font-bold uppercase text-amber-800">Menunggu persetujuan</span>
                                @else
                                    <span class="mt-1 inline-block rounded-full bg-red-100 px-2 py-0.5 text-[9px] font-bold uppercase text-red-800">Dibatalkan</span>
                                @endif
                            </div>
                        </div>
                        @if($transaksi['permintaan'])
                            <p class="mt-2 rounded-lg bg-slate-50 p-2 text-xs text-slate-600"><strong>Alasan:</strong> {{ $transaksi['permintaan']->alasan }}</p>
                            @if($transaksi['permintaan']->cara_pemrosesan === 'admin_langsung')
                                <p class="mt-1 text-[10px] font-bold uppercase text-red-700">Dibatalkan langsung oleh admin</p>
                            @endif
                        @endif

                        @if($transaksi['status'] === 'tercatat')
                            @if($id_transaksi_pembatalan === $transaksi['id'])
                                <div class="mt-3 space-y-2 border-t border-slate-100 pt-3">
                                    <label for="alasan-pembatalan-{{ $transaksi['id'] }}" class="block text-xs font-bold uppercase text-slate-500">Alasan pembatalan (minimal 8 karakter)</label>
                                    <textarea id="alasan-pembatalan-{{ $transaksi['id'] }}" wire:model="alasan_pembatalan" rows="3" maxlength="1000" class="w-full rounded-xl border-slate-300 text-sm" placeholder="Contoh: salah memilih tagihan, pembayaran akan dicatat ulang pada transaksi yang benar."></textarea>
                                    @error('alasan_pembatalan')<p class="text-xs font-bold text-red-600">{{ $message }}</p>@enderror
                                    <div class="flex gap-2">
                                        <button wire:click="ajukanPembatalan({{ $transaksi['id'] }})" wire:confirm="Kirim permintaan pembatalan untuk persetujuan admin/keuangan?" class="flex-1 rounded-lg bg-amber-600 px-3 py-2 text-xs font-bold text-white hover:bg-amber-700">Kirim Permintaan</button>
                                        <button wire:click="batalAjukanPembatalan" class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-bold text-slate-600">Batal</button>
                                    </div>
                                    @if(auth()->user()?->peran === 'admin')
                                        <button wire:click="batalkanLangsungOlehAdmin({{ $transaksi['id'] }})" wire:confirm="Admin akan langsung membatalkan transaksi dan mencatat pengembalian uang sebagai pengeluaran BKU. Gunakan hanya jika uang benar-benar dikembalikan. Alasan wajib diisi. Lanjutkan?" class="w-full rounded-lg border border-red-300 bg-red-50 px-3 py-2 text-xs font-black text-red-800 hover:bg-red-100">Batalkan & Catat Pengembalian</button>
                                    @endif
                                </div>
                            @else
                                <button wire:click="mulaiAjukanPembatalan({{ $transaksi['id'] }})" class="mt-3 w-full rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-xs font-bold text-amber-800 hover:bg-amber-100">Ajukan Pembatalan</button>
                            @endif
                        @endif
                    </article>
                @empty
                    <p class="rounded-xl bg-slate-50 p-3 text-center text-xs text-slate-500">Belum ada riwayat pembayaran.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
            <div class="mb-3 flex items-center justify-between"><div><h2 class="font-black text-slate-800">Konfirmasi Online</h2><p class="text-xs text-slate-500">Pembayaran dengan bukti masuk</p></div><a href="{{ route('konfirmasi.index') }}" class="text-xs font-bold text-indigo-600">Lihat semua</a></div>
            @forelse($menunggu->take(5) as $item)
                <div class="border-t border-slate-100 py-3"><div class="flex items-center justify-between gap-3"><div class="min-w-0"><p class="truncate font-bold text-slate-800">{{ $item->mahasiswa->nama_lengkap }}</p><p class="truncate text-xs text-slate-500">{{ $item->kategori->nama_kategori }}</p></div><span class="whitespace-nowrap text-xs font-black text-orange-600">Rp {{ number_format($item->nominal_pengajuan) }}</span></div></div>
            @empty
                <p class="rounded-xl bg-slate-50 p-3 text-center text-xs text-slate-500">Tidak ada konfirmasi baru.</p>
            @endforelse
        </section>
    </main>
</div>
