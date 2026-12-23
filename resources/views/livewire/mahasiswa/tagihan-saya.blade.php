<div class="py-6 sm:py-12">
    <div class="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8">
        <div class="rounded-2xl bg-white p-4 shadow-xl sm:rounded-lg sm:p-6">
            <h2 class="mb-4 text-xl font-bold">Daftar Tagihan</h2>
            
            <!-- Pesan Sukses/Error -->
            @if(session()->has('pesan'))
                <div class="bg-green-500 text-white p-3 mb-4 rounded">{{ session('pesan') }}</div>
            @endif
            @if(session()->has('error'))
                <div class="bg-red-500 text-white p-3 mb-4 rounded">{{ session('error') }}</div>
            @endif

<div class="space-y-3 lg:hidden">
    @forelse($tagihan as $t)
        <article wire:key="tagihan-mobile-{{ $t->id }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-start justify-between gap-3 border-b border-slate-100 bg-slate-50 p-4">
                <div class="min-w-0">
                    <h3 class="font-bold leading-5 text-slate-900">{{ $t->kategori?->nama_kategori ?? 'Tagihan' }}</h3>
                    <p class="mt-1 text-xs leading-5 text-slate-500">{{ $t->cakupan_tagihan }}</p>
                </div>
                @if($t->status == 'lunas')
                    <span class="shrink-0 rounded-full bg-green-100 px-2.5 py-1 text-[10px] font-bold text-green-700">LUNAS</span>
                @elseif($t->status == 'sebagian')
                    <span class="shrink-0 rounded-full bg-yellow-100 px-2.5 py-1 text-[10px] font-bold text-yellow-700">SEBAGIAN</span>
                @else
                    <span class="shrink-0 rounded-full bg-red-100 px-2.5 py-1 text-[10px] font-bold text-red-700">BELUM BAYAR</span>
                @endif
            </div>
            <div class="grid grid-cols-2 gap-3 p-4">
                <div class="rounded-xl bg-blue-50 p-3"><p class="text-[10px] font-bold uppercase tracking-wide text-blue-600">Total kewajiban</p><p class="mt-1 break-words text-sm font-black text-slate-900">Rp {{ number_format($t->total_harus_bayar) }}</p></div>
                <div class="rounded-xl bg-green-50 p-3"><p class="text-[10px] font-bold uppercase tracking-wide text-green-700">Sudah dibayar</p><p class="mt-1 break-words text-sm font-black text-slate-900">Rp {{ number_format($t->total_dibayar) }}</p></div>
                <div class="col-span-2 rounded-xl bg-red-50 p-3"><p class="text-[10px] font-bold uppercase tracking-wide text-red-600">Sisa tagihan</p><p class="mt-1 break-words text-lg font-black text-red-700">Rp {{ number_format($t->sisa_nominal) }}</p></div>
            </div>
            <div class="flex items-center justify-between gap-3 border-t border-slate-100 px-4 py-3 text-xs text-slate-600">
                <span>Cicilan</span>
                @if($t->pembayaran->isNotEmpty())
                    <span class="text-right font-semibold">{{ $t->pembayaran->count() }} kali · terakhir Rp {{ number_format($t->pembayaran->first()->nominal) }}</span>
                @else
                    <span class="font-semibold">Belum ada</span>
                @endif
            </div>
            @if($t->pembayaran->isNotEmpty())
                <div class="border-t border-slate-100 px-4 py-3">
                    <p class="mb-2 text-[10px] font-bold uppercase tracking-wide text-slate-500">Rincian Cicilan Masuk</p>
                    <div class="space-y-2">
                        @foreach($t->pembayaran as $pembayaran)
                            <div class="flex items-start justify-between gap-3 rounded-xl bg-emerald-50 px-3 py-2">
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-800">Cicilan {{ $loop->iteration }}</p>
                                    <p class="mt-0.5 text-[11px] text-slate-500">
                                        {{ $pembayaran->tanggal_bayar?->format('d/m/Y H:i') ?? 'Tanggal belum dicatat' }}
                                    </p>
                                    @if($pembayaran->metode)
                                        <p class="text-[10px] text-slate-400">{{ ucfirst($pembayaran->metode) }} · #PAY-{{ $pembayaran->id }}</p>
                                    @endif
                                </div>
                                <span class="shrink-0 text-sm font-black text-emerald-700">Rp {{ number_format($pembayaran->nominal) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            <div class="border-t border-slate-100 p-4">
                @if($t->status != 'lunas')
                    <button wire:click="setTagihan({{ $t->id }})" class="w-full rounded-xl bg-blue-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-blue-700">{{ $t->nominal_pengajuan ? 'Ubah Pengajuan' : 'Ajukan Cicilan' }}</button>
                    @if($t->nominal_pengajuan)<p class="mt-2 text-center text-xs font-semibold text-orange-600">Menunggu verifikasi</p>@endif
                @else
                    <p class="text-center text-sm font-bold text-green-700">✓ Tagihan selesai</p>
                @endif
            </div>
        </article>
    @empty
        <div class="rounded-2xl border border-dashed border-slate-300 p-8 text-center italic text-slate-400">Tidak ada tagihan.</div>
    @endforelse
</div>

<div class="hidden overflow-x-auto lg:block">
<table class="w-full min-w-[1000px] border-collapse border">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-3 border text-left">Cakupan Kewajiban</th>
            <th class="p-3 border text-left">Jenis Tagihan</th>
            <th class="p-3 border text-right">Total Kewajiban</th>
            <th class="p-3 border text-right">Sudah Dibayar</th>
            <th class="p-3 border text-right">Sisa</th>
            <th class="p-3 border text-center">Cicilan</th>
            <th class="p-3 border text-center">Status</th>
            <th class="p-3 border text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($tagihan as $t)
        <tr wire:key="tagihan-desktop-{{ $t->id }}" class="hover:bg-gray-50">
            <td class="p-3 border text-sm text-gray-600">
                {{ $t->cakupan_tagihan }}
            </td>
            <td class="p-3 border font-medium">{{ $t->kategori->nama_kategori }}</td>
            <td class="p-3 border text-right font-black text-blue-600">Rp {{ number_format($t->total_harus_bayar) }}</td>
            <td class="p-3 border text-right text-green-600">Rp {{ number_format($t->total_dibayar) }}</td>
            <td class="p-3 border text-right font-black text-red-600">Rp {{ number_format($t->sisa_nominal) }}</td>
            <td class="p-3 border text-center text-xs">
                @if($t->pembayaran->isNotEmpty())
                    <strong class="block text-center text-slate-700">{{ $t->pembayaran->count() }} kali pembayaran</strong>
                    <div class="mt-2 space-y-1.5">
                        @foreach($t->pembayaran as $pembayaran)
                            <div class="rounded-lg border border-emerald-100 bg-emerald-50 px-2 py-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold text-slate-600">{{ $pembayaran->tanggal_bayar?->format('d/m/Y') ?? '-' }}</span>
                                    <span class="font-black text-emerald-700">Rp {{ number_format($pembayaran->nominal) }}</span>
                                </div>
                                <div class="mt-0.5 text-[10px] text-slate-500">
                                    {{ $pembayaran->tanggal_bayar?->format('H:i') ? 'Jam '.$pembayaran->tanggal_bayar->format('H:i').' · ' : '' }}{{ ucfirst($pembayaran->metode ?? 'Pembayaran') }} · #PAY-{{ $pembayaran->id }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-slate-400">Belum ada</div>
                @endif
            </td>
            <td class="p-3 border text-center">
                @if($t->status == 'lunas')
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">LUNAS</span>
                @elseif($t->status == 'sebagian')
                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">SEBAGIAN</span>
                @else
                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">BELUM BAYAR</span>
                @endif
            </td>
            <td class="p-3 border text-center">
                @if($t->status != 'lunas')
                    <button wire:click="setTagihan({{ $t->id }})" class="bg-blue-600 text-white px-3 py-1 rounded text-xs">
                        {{ $t->nominal_pengajuan ? 'Ubah Pengajuan' : 'Ajukan Cicilan' }}
                    </button>
                    @if($t->nominal_pengajuan)
                        <div class="mt-1 text-[10px] text-orange-600">Menunggu verifikasi</div>
                    @endif
                @else
                    <span class="text-green-600 font-bold">Selesai</span>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="8" class="p-4 text-center italic text-gray-400">Tidak ada tagihan.</td></tr>
        @endforelse
    </tbody>
</table>
</div>

            <!-- MODAL / FORM UPLOAD -->
            @if($id_tagihan_dipilih)
            <div class="mt-10 p-6 bg-blue-50 border-2 border-blue-200 rounded-lg shadow-inner">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-blue-800 uppercase">Ajukan Cicilan</h3>
                    <button wire:click="$set('id_tagihan_dipilih', null)" class="text-red-500 font-bold">Batal</button>
                </div>

                <div class="space-y-4">
                    <div class="rounded-lg bg-white border border-blue-200 p-3 text-sm text-blue-900">
                        Masukkan nominal cicilan. Nilai ini akan diperiksa dan dikonfirmasi oleh admin.
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nominal Cicilan (Rp)</label>
                        <input type="number" min="1" wire:model="nominal_bayar" class="w-full rounded border-gray-300" placeholder="Contoh: 500000">
                        @error('nominal_bayar') <span class="text-red-600 text-xs mt-1 block font-bold">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Foto Bukti Transfer (Format JPG/PNG, Max 2MB)</label>
                        <input type="file" wire:model="foto_bukti" class="w-full">
                        
                        <!-- Peringatan Error Per Kolom -->
                        @error('foto_bukti') <span class="text-red-600 text-xs mt-1 block font-bold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Progress Loading UI -->
                    <div wire:loading wire:target="foto_bukti" class="text-blue-600 font-bold italic text-sm">
                        🔄 Sedang memproses file... mohon tunggu...
                    </div>

                    @if ($foto_bukti)
                        <div class="mt-2">
                            <p class="text-xs text-gray-500 mb-1">Preview Gambar:</p>
                            <img src="{{ $foto_bukti->temporaryUrl() }}" class="w-48 h-auto rounded border shadow">
                        </div>
                    @endif

                    <button wire:click="simpanBukti" 
                        wire:loading.attr="disabled"
                        class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg shadow-md transition disabled:bg-gray-400">
                        KIRIM BUKTI PEMBAYARAN
                    </button>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
