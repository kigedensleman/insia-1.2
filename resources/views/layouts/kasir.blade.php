<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kasir - {{ config('app.name', 'Kampus') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="min-h-screen bg-slate-100 font-sans antialiased">
    @php
        $jumlahMenungguKasir = \App\Models\TagihanMahasiswa::whereNotNull('bukti_pembayaran')
            ->whereIn('status', ['belum_bayar', 'sebagian'])
            ->count();
    @endphp

    <header class="sticky top-0 z-40 border-b border-indigo-800 bg-indigo-700 text-white shadow-lg">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
            <a href="{{ route('keuangan.kasir') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 text-lg">💳</span>
                <span><span class="block text-[10px] font-bold uppercase tracking-widest text-indigo-200">Sistem
                        Kampus</span><span class="block text-lg font-black">Kasir</span></span>
            </a>
            <nav aria-label="Menu kasir" class="hidden items-center gap-1 lg:flex">
                <a href="{{ route('keuangan.kasir') }}"
                    class="rounded-lg px-3 py-2 text-sm font-bold {{ request()->routeIs('keuangan.kasir') ? 'bg-white/20 text-white' : 'text-indigo-100 hover:bg-white/10' }}">Pembayaran
                    Langsung</a>
                <a href="{{ route('konfirmasi.index') }}"
                    class="rounded-lg px-3 py-2 text-sm font-bold {{ request()->routeIs('konfirmasi.index') ? 'bg-white/20 text-white' : 'text-indigo-100 hover:bg-white/10' }}">Konfirmasi
                    @if ($jumlahMenungguKasir > 0)
                        <span
                            class="ml-1 rounded-full bg-red-500 px-1.5 py-0.5 text-[10px]">{{ $jumlahMenungguKasir }}</span>
                    @endif
                </a>
                <a href="{{ route('keuangan.riwayat-pembayaran') }}"
                    class="rounded-lg px-3 py-2 text-sm font-bold {{ request()->routeIs('keuangan.riwayat-pembayaran') ? 'bg-white/20 text-white' : 'text-indigo-100 hover:bg-white/10' }}">Riwayat
                    Pembayaran</a>
                <a href="{{ route('keuangan.kuitansi-global') }}"
                    class="rounded-lg px-3 py-2 text-sm font-bold {{ request()->routeIs('keuangan.kuitansi-global') ? 'bg-white/20 text-white' : 'text-indigo-100 hover:bg-white/10' }}">Kuitansi
                    Global</a>
            </nav>
            <details class="relative shrink-0">
                <summary
                    class="cursor-pointer list-none rounded-lg border border-white/25 px-3 py-2 text-xs font-bold text-white hover:bg-white/10">
                    Menu Keuangan <span aria-hidden="true">⌄</span></summary>
                <div
                    class="absolute right-0 top-full z-50 mt-2 max-h-[75vh] w-64 overflow-y-auto rounded-xl border border-slate-200 bg-white py-2 text-slate-700 shadow-xl">
                    <a class="block px-4 py-2 text-sm hover:bg-indigo-50"
                        href="{{ route('keuangan.laporan-pembayaran-mahasiswa') }}">Laporan per Mahasiswa</a>
                </div>
            </details>
            <div class="flex items-center gap-3">
                <div class="hidden text-right sm:block"><span
                        class="block max-w-[160px] truncate text-xs font-bold">{{ auth()->user()->name }}</span><span
                        class="text-[10px] text-indigo-200">{{ auth()->user()->peran }}</span></div>
                <form method="POST" action="{{ route('logout') }}" class="hidden lg:block">
                    @csrf
                    <button type="submit"
                        class="rounded-lg border border-white/25 px-3 py-2 text-xs font-bold text-white hover:bg-white/10">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="min-h-[calc(100vh-140px)]">{{ $slot }}</main>

    <nav class="sticky bottom-0 z-40 border-t border-slate-200 bg-white shadow-[0_-4px_12px_rgba(15,23,42,.08)]">
        <div class="mx-auto grid max-w-xl grid-cols-5 px-1 py-2 lg:hidden">
            <a href="{{ route('keuangan.kasir') }}"
                class="flex flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-center text-[10px] font-bold {{ request()->routeIs('keuangan.kasir') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500' }}">
                <span class="text-lg">🏠</span><span>Kasir</span>
            </a>
            <a href="{{ route('konfirmasi.index') }}"
                class="relative flex flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-center text-[10px] font-bold {{ request()->routeIs('konfirmasi.index') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500' }}">
                <span class="text-lg">🔔</span><span>Konfirmasi</span>
                @if ($jumlahMenungguKasir > 0)
                    <span
                        class="absolute right-2 top-1 inline-flex min-h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[9px] text-white">{{ $jumlahMenungguKasir }}</span>
                @endif
            </a>
            <a href="{{ route('keuangan.riwayat-pembayaran') }}"
                class="flex flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-center text-[10px] font-bold {{ request()->routeIs('keuangan.riwayat-pembayaran') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500' }}">
                <span class="text-lg">🧾</span><span>Riwayat</span>
            </a>
            <a href="{{ route('keuangan.kuitansi-global') }}"
                class="flex flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-center text-[10px] font-bold {{ request()->routeIs('keuangan.kuitansi-global') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500' }}">
                <span class="text-lg">📄</span><span>Kuitansi</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="flex">
                @csrf
                <button type="submit"
                    class="flex w-full flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-bold text-slate-500"><span
                        class="text-lg">↪</span><span>Keluar</span></button>
            </form>
        </div>
    </nav>

    @stack('modals')
    @livewireScripts
</body>

</html>
