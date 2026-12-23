<div class="min-h-screen bg-slate-50 py-6 sm:py-8">
    <main class="mx-auto max-w-6xl space-y-5 px-3 sm:px-6 lg:px-8">
        <section class="rounded-2xl bg-gradient-to-r from-indigo-900 to-blue-700 p-5 text-white shadow sm:p-7">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-200">Laporan Keuangan</p>
            <h1 class="mt-1 text-2xl font-black">Rincian Pembayaran per Mahasiswa</h1>
            <p class="mt-2 text-sm text-indigo-100">Lihat seluruh tagihan, pembayaran yang tercatat, dan sisa kewajiban setiap mahasiswa.</p>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            @if(!$mahasiswaTerpilih)
                <label for="cari-laporan-mahasiswa" class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-500">Cari mahasiswa</label>
                <input id="cari-laporan-mahasiswa" type="search" wire:model.live.debounce.300ms="cari" placeholder="Ketik nama, NIM, atau program studi..." class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                @if(trim($cari) !== '')
                    <div class="mt-3 divide-y divide-slate-100 rounded-xl border border-slate-200">
                        @forelse($hasilCari as $mhs)
                            <button wire:key="pilih-mhs-laporan-{{ $mhs->id_mhs }}" wire:click="pilihMahasiswa({{ $mhs->id_mhs }})" class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left hover:bg-indigo-50">
                                <span><strong class="block text-sm text-slate-900">{{ $mhs->nama_lengkap }}</strong><span class="text-xs text-slate-500">NIM {{ $mhs->nim ?: '-' }} · {{ $mhs->prodi?->nama_prodi ?? 'Prodi belum diisi' }} · Angkatan {{ $mhs->angkatan ?: '-' }}</span></span>
                                <span class="text-xs font-bold text-indigo-700">Lihat rincian →</span>
                            </button>
                        @empty
                            <p class="p-4 text-sm text-slate-500">Mahasiswa tidak ditemukan.</p>
                        @endforelse
                    </div>
                @else
                    <p class="mt-2 text-xs text-slate-500">Cari lalu pilih mahasiswa untuk membuka rincian semua tagihannya.</p>
                @endif
            @else
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-indigo-600">Mahasiswa terpilih</p>
                        <h2 class="mt-1 text-lg font-black text-slate-900">{{ $mahasiswaTerpilih->nama_lengkap }}</h2>
                        <p class="text-xs text-slate-500">NIM {{ $mahasiswaTerpilih->nim ?: '-' }} · {{ $mahasiswaTerpilih->prodi?->nama_prodi ?? 'Prodi belum diisi' }} · Angkatan {{ $mahasiswaTerpilih->angkatan ?: '-' }}</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @php
                            $tautanLaporan = \Illuminate\Support\Facades\URL::temporarySignedRoute('keuangan.laporan-pembayaran-mahasiswa.bagikan', now()->addDays(30), ['mahasiswa' => $mahasiswaTerpilih->id_mhs]);
                        @endphp
                        <a href="{{ route('keuangan.laporan-pembayaran-mahasiswa.cetak', $mahasiswaTerpilih->id_mhs) }}" target="_blank" rel="noopener" class="rounded-lg bg-slate-800 px-3 py-2 text-xs font-bold text-white hover:bg-slate-900">Cetak laporan rincian</a>
                        <a href="https://wa.me/?text={{ urlencode('Laporan rincian pembayaran ' . $mahasiswaTerpilih->nama_lengkap . ': ' . $tautanLaporan) }}" target="_blank" rel="noopener" class="rounded-lg bg-emerald-600 px-3 py-2 text-xs font-bold text-white hover:bg-emerald-700">Bagikan laporan via WhatsApp</a>
                        <a href="{{ route('keuangan.kuitansi.mahasiswa.cetak', $mahasiswaTerpilih->id_mhs) }}" target="_blank" rel="noopener" class="rounded-lg bg-indigo-700 px-3 py-2 text-xs font-bold text-white hover:bg-indigo-800">Cetak semua kuitansi</a>
                        <a href="https://wa.me/?text={{ urlencode('Kuitansi seluruh pembayaran ' . $mahasiswaTerpilih->nama_lengkap . ': ' . \Illuminate\Support\Facades\URL::temporarySignedRoute('keuangan.kuitansi.mahasiswa.bagikan', now()->addDays(30), ['mahasiswa' => $mahasiswaTerpilih->id_mhs])) }}" target="_blank" rel="noopener" class="rounded-lg bg-emerald-600 px-3 py-2 text-xs font-bold text-white hover:bg-emerald-700">Bagikan semua via WhatsApp</a>
                        <button wire:click="resetPilihan" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700">Ganti mahasiswa</button>
                    </div>
                </div>
            @endif
        </section>

        @if($mahasiswaTerpilih)
            @php
                $totalTagihan = $tagihan->sum(fn ($item) => (float) $item->total_harus_bayar);
                $totalPembayaran = $tagihan->sum(fn ($item) => (float) $item->pembayaran->sum('nominal'));
                $totalSisa = $tagihan->sum(fn ($item) => max(0, (float) $item->total_harus_bayar - (float) $item->pembayaran->sum('nominal')));
            @endphp
            <section class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-xs font-bold uppercase text-slate-500">Total kewajiban</p><p class="mt-1 text-xl font-black text-slate-900">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</p></div>
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4"><p class="text-xs font-bold uppercase text-emerald-700">Total dibayar</p><p class="mt-1 text-xl font-black text-emerald-900">Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</p></div>
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4"><p class="text-xs font-bold uppercase text-amber-700">Total sisa</p><p class="mt-1 text-xl font-black text-amber-900">Rp {{ number_format($totalSisa, 0, ',', '.') }}</p></div>
            </section>

            <section class="space-y-3">
                @forelse($tagihan as $item)
                    @php
                        $dibayar = (float) $item->pembayaran->sum('nominal');
                        $sisa = max(0, (float) $item->total_harus_bayar - $dibayar);
                    @endphp
                    <article wire:key="laporan-tagihan-{{ $item->id }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-start sm:justify-between sm:p-5">
                            <div><h3 class="font-black text-slate-900">{{ $item->kategori?->nama_kategori ?? 'Komponen tagihan tidak tersedia' }}</h3><p class="mt-1 text-xs text-slate-500">{{ $item->cakupan_tagihan }}@if($item->periode) · {{ $item->periode->tahun_ajaran }} {{ $item->periode->semester }}@endif</p></div>
                            <span class="w-fit rounded-full px-3 py-1 text-[10px] font-black uppercase {{ $sisa <= 0 ? 'bg-emerald-100 text-emerald-800' : ($dibayar > 0 ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">{{ $sisa <= 0 ? 'Lunas' : ($dibayar > 0 ? 'Sebagian' : 'Belum dibayar') }}</span>
                        </div>
                        <dl class="grid grid-cols-1 gap-3 p-4 sm:grid-cols-3 sm:p-5">
                            <div><dt class="text-xs text-slate-500">Nilai tagihan</dt><dd class="mt-1 font-bold text-slate-900">Rp {{ number_format($item->total_harus_bayar, 0, ',', '.') }}</dd></div>
                            <div><dt class="text-xs text-slate-500">Sudah dibayar</dt><dd class="mt-1 font-bold text-emerald-700">Rp {{ number_format($dibayar, 0, ',', '.') }}</dd></div>
                            <div><dt class="text-xs text-slate-500">Sisa tagihan</dt><dd class="mt-1 font-black text-indigo-700">Rp {{ number_format($sisa, 0, ',', '.') }}</dd></div>
                        </dl>
                        @if($item->pembayaran->isNotEmpty())
                            <div class="border-t border-slate-100 bg-slate-50 px-4 py-3 sm:px-5">
                                <p class="mb-2 text-[10px] font-bold uppercase tracking-wide text-slate-500">Riwayat pembayaran tercatat</p>
                                <div class="space-y-2">
                                    @foreach($item->pembayaran as $pembayaran)
                                        <div class="flex flex-col gap-2 rounded-lg bg-white p-3 text-xs sm:flex-row sm:items-center sm:justify-between">
                                            <span class="text-slate-600">{{ $pembayaran->tanggal_bayar?->format('d/m/Y H:i') }} · {{ ucfirst($pembayaran->metode ?? '-') }} · #PAY-{{ $pembayaran->id }} @if($pembayaran->status === 'menunggu_pembatalan')<strong class="text-amber-700">· Menunggu pembatalan</strong>@endif</span>
                                            @php
                                                $tautanShareSatuan = \Illuminate\Support\Facades\URL::temporarySignedRoute('kuitansi.bagikan', now()->addDays(30), ['id' => $pembayaran->id]);
                                                $teksShareSatuan = 'Kuitansi pembayaran #PAY-' . $pembayaran->id . ' ' . $mahasiswaTerpilih->nama_lengkap . ': ' . $tautanShareSatuan;
                                            @endphp
                                            <span class="flex flex-wrap items-center justify-between gap-3 sm:justify-end"><strong class="text-slate-900">Rp {{ number_format($pembayaran->nominal, 0, ',', '.') }}</strong><span class="flex gap-3"><a href="{{ route('keuangan.pembayaran.cetak', $pembayaran->id) }}" target="_blank" rel="noopener" class="font-bold text-indigo-700">Cetak</a><a href="https://wa.me/?text={{ urlencode($teksShareSatuan) }}" target="_blank" rel="noopener" class="font-bold text-emerald-700">Bagikan</a></span></span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <p class="border-t border-slate-100 px-4 py-3 text-xs text-slate-500">Belum ada pembayaran tercatat untuk tagihan ini.</p>
                        @endif
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Mahasiswa ini belum memiliki tagihan.</div>
                @endforelse
            </section>
        @endif
    </main>
</div>
