<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Portal Mahasiswa</p>
                <h1 class="mt-1 text-xl font-black text-slate-900 sm:text-2xl">Dashboard</h1>
            </div>
            <a href="{{ route('profile.show') }}" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-bold text-slate-700 shadow-sm transition hover:border-indigo-300 hover:text-indigo-700">Profil</a>
        </div>
    </x-slot>

    @php
        $namaMahasiswa = $mahasiswa?->nama_lengkap ?? Auth::user()->name;
        $punyaTunggakan = $sisaTagihan > 0;
        $menuMahasiswa = [
            ['judul' => 'Kartu Rencana Studi', 'singkatan' => 'KRS', 'deskripsi' => 'Rencanakan mata kuliah untuk semester berjalan.', 'warna' => 'indigo'],
            ['judul' => 'Kartu Hasil Studi', 'singkatan' => 'KHS', 'deskripsi' => 'Lihat hasil studi dan nilai per semester.', 'warna' => 'violet'],
            ['judul' => 'Jadwal Kuliah', 'singkatan' => 'JADWAL', 'deskripsi' => 'Pantau jadwal kelas dan perkuliahan.', 'warna' => 'blue'],
            ['judul' => 'Presensi', 'singkatan' => 'HADIR', 'deskripsi' => 'Pantau kehadiran selama perkuliahan.', 'warna' => 'teal'],
            ['judul' => 'Nilai Akademik', 'singkatan' => 'NILAI', 'deskripsi' => 'Ringkasan nilai dan pencapaian akademik.', 'warna' => 'amber'],
            ['judul' => 'Pengumuman', 'singkatan' => 'INFO', 'deskripsi' => 'Informasi terbaru dari kampus.', 'warna' => 'rose'],
        ];
    @endphp

    <div class="min-h-[calc(100vh-4rem)] bg-slate-50 pb-10">
        <main class="mx-auto max-w-7xl space-y-6 px-4 py-5 sm:px-6 sm:py-8 lg:px-8">
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-700 via-indigo-700 to-blue-600 p-5 text-white shadow-xl sm:p-8">
                <div class="absolute -right-12 -top-16 h-56 w-56 rounded-full bg-white/10"></div>
                <div class="absolute -bottom-24 right-24 h-48 w-48 rounded-full bg-blue-400/20"></div>
                <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                    <div class="max-w-2xl">
                        <p class="text-sm font-semibold text-indigo-100">Selamat datang,</p>
                        <h2 class="mt-1 text-2xl font-black leading-tight sm:text-3xl">{{ $namaMahasiswa }}</h2>
                        <p class="mt-3 max-w-xl text-sm leading-6 text-indigo-100 sm:text-base">Pantau pembayaran dan akses informasi akademik Anda dari satu tempat.</p>
                        <div class="mt-5 flex flex-wrap gap-2 text-xs font-semibold sm:text-sm">
                            <span class="rounded-full bg-white/15 px-3 py-1.5">NIM {{ $mahasiswa?->nim ?: '-' }}</span>
                            <span class="rounded-full bg-white/15 px-3 py-1.5">{{ $mahasiswa?->prodi?->nama_prodi ?? 'Program studi belum tersedia' }}</span>
                            <span class="rounded-full bg-white/15 px-3 py-1.5">Angkatan {{ $mahasiswa?->angkatan ?: '-' }}</span>
                        </div>
                    </div>
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center self-start rounded-2xl border border-white/20 bg-white/10 text-3xl font-black sm:h-24 sm:w-24 sm:self-center">
                        {{ mb_strtoupper(mb_substr($namaMahasiswa, 0, 1)) }}
                    </div>
                </div>
            </section>

            @if(!$mahasiswa)
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                    Data mahasiswa belum terhubung ke akun ini. Silakan hubungi administrator kampus.
                </div>
            @endif

            @if($punyaTunggakan)
                <section class="flex flex-col gap-4 rounded-2xl border border-amber-200 bg-amber-50 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
                    <div class="flex gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3l-7.6-13.1a2 2 0 0 0-3.4 0Z"/></svg>
                        </span>
                        <div><h3 class="font-bold text-amber-950">Masih ada tagihan yang perlu diselesaikan</h3><p class="mt-1 text-sm text-amber-800">Sisa tagihan Anda <strong>Rp {{ number_format($sisaTagihan) }}</strong>.</p></div>
                    </div>
                    <a href="{{ route('mahasiswa.tagihan') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-amber-700 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-amber-800">Lihat tagihan</a>
                </section>
            @else
                <section class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/></svg></span>
                    <div><h3 class="font-bold text-emerald-950">Pembayaran Anda sudah tercatat</h3><p class="text-sm text-emerald-800">Tidak ada sisa tagihan saat ini.</p></div>
                </section>
            @endif

            <section aria-label="Ringkasan keuangan" class="grid grid-cols-1 gap-3 sm:grid-cols-3 sm:gap-4">
                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Kewajiban</p>
                    <p class="mt-2 break-words text-xl font-black tracking-tight text-slate-900 sm:text-3xl">Rp {{ number_format($totalKewajiban) }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $jumlahTagihan }} komponen tagihan</p>
                </article>
                <article class="rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm sm:p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Sudah Dibayar</p>
                    <p class="mt-2 break-words text-xl font-black tracking-tight text-emerald-700 sm:text-3xl">Rp {{ number_format($totalDibayar) }}</p>
                    <p class="mt-1 text-xs text-slate-500">Akumulasi pembayaran tercatat</p>
                </article>
                <article class="rounded-2xl border {{ $punyaTunggakan ? 'border-amber-100' : 'border-slate-200' }} bg-white p-4 shadow-sm sm:p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Sisa Tagihan</p>
                    <p class="mt-2 break-words text-xl font-black tracking-tight {{ $punyaTunggakan ? 'text-amber-700' : 'text-slate-900' }} sm:text-3xl">Rp {{ number_format($sisaTagihan) }}</p>
                    <p class="mt-1 text-xs text-slate-500">Status kewajiban saat ini</p>
                </article>
            </section>

            <section id="menu-akademik" class="scroll-mt-24">
                <div class="mb-4 flex items-end justify-between gap-3">
                    <div><p class="text-xs font-bold uppercase tracking-[0.16em] text-indigo-600">Layanan kampus</p><h2 class="mt-1 text-xl font-black text-slate-900">Menu Mahasiswa</h2></div>
                    <span class="hidden text-xs text-slate-500 sm:inline">Fitur yang belum tersedia ditandai “Segera hadir”</span>
                </div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <a href="{{ route('mahasiswa.tagihan') }}" class="group rounded-2xl border border-indigo-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-400 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <div class="flex items-start justify-between"><span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" d="M3 10h18M7 15h3"/></svg></span><span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-emerald-700">Aktif</span></div>
                        <h3 class="mt-4 font-bold text-slate-900">Tagihan & Pembayaran</h3><p class="mt-1 text-sm leading-5 text-slate-500">Lihat kewajiban, ajukan pembayaran, dan pantau status.</p><span class="mt-4 inline-flex text-sm font-bold text-indigo-700 group-hover:text-indigo-900">Buka layanan <span class="ml-1" aria-hidden="true">→</span></span>
                    </a>
                    @foreach($menuMahasiswa as $menu)
                        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex items-start justify-between"><span class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-xs font-black tracking-wide text-slate-600">{{ $menu['singkatan'] }}</span><span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-slate-500">Segera hadir</span></div>
                            <h3 class="mt-4 font-bold text-slate-900">{{ $menu['judul'] }}</h3><p class="mt-1 text-sm leading-5 text-slate-500">{{ $menu['deskripsi'] }}</p>
                        </article>
                    @endforeach
                    <a href="{{ route('profile.show') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <div class="flex items-start justify-between"><span class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-slate-600"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path stroke-linecap="round" d="M5 21a7 7 0 0 1 14 0"/></svg></span><span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-emerald-700">Aktif</span></div>
                        <h3 class="mt-4 font-bold text-slate-900">Profil Saya</h3><p class="mt-1 text-sm leading-5 text-slate-500">Perbarui informasi akun dan keamanan profil.</p><span class="mt-4 inline-flex text-sm font-bold text-indigo-700 group-hover:text-indigo-900">Buka profil <span class="ml-1" aria-hidden="true">→</span></span>
                    </a>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-2 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div><h2 class="font-black text-slate-900">Pembayaran Terbaru</h2><p class="mt-1 text-sm text-slate-500">Transaksi terakhir yang tercatat pada akun Anda.</p></div>
                    <a href="{{ route('mahasiswa.tagihan') }}" class="text-sm font-bold text-indigo-700 hover:text-indigo-900">Lihat semua pembayaran →</a>
                </div>
                @if($pembayaranTerbaru->isNotEmpty())
                    <div class="divide-y divide-slate-100">
                        @foreach($pembayaranTerbaru as $pembayaran)
                            <div class="flex items-center justify-between gap-3 p-4 sm:px-5">
                                <div class="min-w-0"><p class="truncate font-bold text-slate-800">{{ $pembayaran->tagihan?->kategori?->nama_kategori ?? 'Pembayaran tagihan' }}</p><p class="mt-1 text-xs text-slate-500">{{ $pembayaran->tanggal_bayar?->format('d M Y, H:i') ?? '-' }} · {{ ucfirst($pembayaran->metode ?? 'Pembayaran') }}</p></div>
                                <p class="shrink-0 text-sm font-black text-emerald-700">Rp {{ number_format($pembayaran->nominal) }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-8 text-center"><p class="font-semibold text-slate-700">Belum ada transaksi pembayaran</p><p class="mt-1 text-sm text-slate-500">Riwayat pembayaran akan muncul di sini setelah transaksi tercatat.</p></div>
                @endif
            </section>

            <p class="px-1 text-center text-xs text-slate-400">Butuh bantuan? Hubungi bagian administrasi kampus.</p>
        </main>
    </div>
</x-app-layout>
