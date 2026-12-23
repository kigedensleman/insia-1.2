<div>
    <nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
        <!-- Primary Navigation Menu (Baris Utama Desktop) -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <!-- Logo -->
                    <div class="shrink-0 flex items-center">
                        <a href="{{ route('dashboard') }}">
                            <x-application-mark class="block h-9 w-auto" />
                        </a>
                    </div>

                    <!-- Navigation Links (Desktop) -->
                    <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                        <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>

                        <!-- DROPDOWN AKADEMIK -->
                        @if (in_array(Auth::user()->peran, ['superadmin', 'admin', 'akademik'], true))
                            <div class="hidden sm:flex sm:items-center sm:ms-2">
                                <x-dropdown align="left" width="48">
                                    <x-slot name="trigger">
                                        <button
                                            class="inline-flex items-center px-3 py-6 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                            <div>Akademik</div>
                                            <div class="ms-1">
                                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">
                                        <x-dropdown-link href="{{ route('periode.index') }}"> Periode Akademik
                                        </x-dropdown-link>
                                        <x-dropdown-link href="{{ route('mahasiswa') }}"> Data Mahasiswa </x-dropdown-link>
                                        <x-dropdown-link href="{{ route('prodi') }}"> Data Prodi </x-dropdown-link>
                                    </x-slot>
                                </x-dropdown>
                            </div>
                        @endif

                        <!-- DROPDOWN KEUANGAN -->
                        @if (in_array(Auth::user()->peran, ['superadmin', 'admin', 'keuangan'], true))
                            <div class="hidden sm:flex sm:items-center sm:ms-2">
                                <x-dropdown align="left" width="60">
                                    <x-slot name="trigger">
                                        <button
                                            class="inline-flex items-center px-3 py-6 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                            <div>Keuangan</div>
                                            <div class="ms-1">
                                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">
                                        <div class="block px-4 py-2 text-xs text-gray-400 uppercase font-bold">Mahasiswa
                                        </div>
                                        <x-dropdown-link href="{{ route('konfirmasi.index') }}"> Konfirmasi Bayar
                                        </x-dropdown-link>
                                        <x-dropdown-link href="{{ route('kategori.index') }}"> Kategori Biaya
                                        </x-dropdown-link>
                                        <x-dropdown-link href="{{ route('tagihan.index') }}"> Kelola Tagihan
                                        </x-dropdown-link>
                                        <x-dropdown-link href="{{ route('keuangan.laporan') }}"> Laporan Pembayaran
                                        </x-dropdown-link>
                                        <x-dropdown-link href="{{ route('keuangan.laporan-pembayaran-mahasiswa') }}">
                                            Laporan per Mahasiswa </x-dropdown-link>
                                        <x-dropdown-link href="{{ route('keuangan.laporan-global') }}"> Laporan Global
                                        </x-dropdown-link>
                                        <x-dropdown-link href="{{ route('keuangan.kelola-tagihan') }}"> Maintenance Tagihan
                                        </x-dropdown-link>
                                        <x-dropdown-link href="{{ route('keuangan.pembatalan.index') }}"> Permintaan
                                            Pembatalan Pembayaran </x-dropdown-link>

                                        <div class="border-t border-gray-200"></div>
                                        <div class="block px-4 py-2 text-xs text-gray-400 uppercase font-bold">Kas Umum
                                            Kampus</div>
                                        <x-dropdown-link href="{{ route('keuangan.kas') }}"> Arus Kas (BKU)
                                        </x-dropdown-link>
                                        <x-dropdown-link href="{{ route('keuangan.kategori-kas') }}"> Kategori Kas
                                        </x-dropdown-link>
                                        <x-dropdown-link href="{{ route('keuangan.rekening-kas') }}"> Rekening Kas &
                                            Pemindahbukuan </x-dropdown-link>
                                    </x-slot>
                                </x-dropdown>
                            </div>
                        @endif

                        @if (in_array(Auth::user()->peran, ['superadmin', 'admin', 'keuangan', 'kasir'], true))
                            <div class="hidden sm:flex sm:items-center sm:ms-2">
                                <x-dropdown align="left" width="56">
                                    <x-slot name="trigger">
                                        <button
                                            class="inline-flex items-center px-3 py-6 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                            <div>Kasir</div>
                                            <div class="ms-1"><svg class="fill-current h-4 w-4"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                        clip-rule="evenodd" />
                                                </svg></div>
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">
                                        <x-dropdown-link href="{{ route('keuangan.kasir') }}">Pembayaran
                                            Langsung</x-dropdown-link>
                                        <x-dropdown-link href="{{ route('keuangan.riwayat-pembayaran') }}">Riwayat
                                            Pembayaran</x-dropdown-link>
                                        <x-dropdown-link href="{{ route('keuangan.kuitansi-global') }}">Kuitansi
                                            Global</x-dropdown-link>
                                        @if (Auth::user()->peran === 'kasir')
                                            <x-dropdown-link
                                                href="{{ route('keuangan.laporan-pembayaran-mahasiswa') }}">Laporan per
                                                Mahasiswa</x-dropdown-link>
                                        @endif
                                        @php
                                            $jumlahMenungguKasir = \App\Models\TagihanMahasiswa::whereNotNull(
                                                'bukti_pembayaran',
                                            )
                                                ->whereIn('status', ['belum_bayar', 'sebagian'])
                                                ->count();
                                        @endphp
                                        <x-dropdown-link href="{{ route('konfirmasi.index') }}">
                                            Konfirmasi Pembayaran
                                            @if ($jumlahMenungguKasir > 0)
                                                <span
                                                    class="ml-2 inline-flex items-center justify-center rounded-full bg-red-600 px-2 py-0.5 text-[10px] font-bold text-white">{{ $jumlahMenungguKasir }}</span>
                                            @endif
                                        </x-dropdown-link>
                                    </x-slot>
                                </x-dropdown>
                            </div>
                        @endif

                        <!-- DROPDOWN PENGATURAN (BARU) -->
                        @if (in_array(Auth::user()->peran, ['superadmin', 'admin'], true))
                            <div class="hidden sm:flex sm:items-center sm:ms-2">
                                <x-dropdown align="left" width="48">
                                    <x-slot name="trigger">
                                        <button
                                            class="inline-flex items-center px-3 py-6 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                            <div>Pengaturan</div>
                                            <div class="ms-1">
                                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">
                                        <x-dropdown-link href="{{ route('admin.users') }}"> Kelola User </x-dropdown-link>
                                    </x-slot>
                                </x-dropdown>
                            </div>
                        @endif

                        <!-- MENU MAHASISWA -->
                        @if (Auth::user()->peran == 'mahasiswa')
                            <x-nav-link href="{{ route('mahasiswa.tagihan') }}" :active="request()->routeIs('mahasiswa.tagihan')">
                                {{ __('Tagihan Saya') }}
                            </x-nav-link>
                            <x-nav-link href="{{ route('dashboard') }}#menu-akademik">{{ __('KRS / KHS') }}</x-nav-link>
                        @endif
                    </div>
                </div>

                <!-- Settings Dropdown (Kanan Desktop) -->
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <div class="ms-3 relative">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <span class="inline-flex rounded-md">
                                    <button type="button"
                                        class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                        {{ Auth::user()->name }} ({{ Auth::user()->peran }})
                                        <svg class="ms-2 -me-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </button>
                                </span>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link href="{{ route('profile.show') }}"> Profile </x-dropdown-link>
                                <div class="border-t border-gray-200"></div>
                                <form method="POST" action="{{ route('logout') }}" x-data>
                                    @csrf
                                    <x-dropdown-link href="{{ route('logout') }}" @click.prevent="$root.submit();"> Log
                                        Out </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </div>

                <!-- Hamburger (Mobile) -->
                @if (Auth::user()->peran !== 'mahasiswa')
                <div class="-me-2 flex items-center sm:hidden">
                    <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                @endif
            </div>
        </div>

        <!-- Responsive Navigation Menu (Mobile) -->
        <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden bg-gray-50 border-t border-gray-200">
            <div class="pt-2 pb-3 space-y-1">
                <x-responsive-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')"> Dashboard
                </x-responsive-nav-link>

                @if (Auth::user()->peran == 'mahasiswa')
                    <div class="border-t border-gray-200 my-2"></div>
                    <div class="px-4 py-2 text-xs text-gray-400 uppercase font-bold">Layanan Mahasiswa</div>
                    <x-responsive-nav-link href="{{ route('mahasiswa.tagihan') }}" :active="request()->routeIs('mahasiswa.tagihan')"> Tagihan & Pembayaran
                    </x-responsive-nav-link>
                    <x-responsive-nav-link href="{{ route('dashboard') }}#menu-akademik"> Menu Akademik
                    </x-responsive-nav-link>
                @endif

                <!-- Menu Responsive Admin/Pengaturan -->
                @if (Auth::user()->peran == 'admin')
                    <div class="border-t border-gray-200 my-2"></div>
                    <div class="px-4 py-2 text-xs text-gray-400 uppercase font-bold">Pengaturan</div>
                    <x-responsive-nav-link href="{{ route('admin.users') }}"> Kelola User </x-responsive-nav-link>
                @endif

                @if (in_array(Auth::user()->peran, ['admin', 'keuangan'], true))
                    <div class="border-t border-gray-200 my-2"></div>
                    <div class="px-4 py-2 text-xs text-gray-400 uppercase font-bold">Keuangan</div>
                    <x-responsive-nav-link href="{{ route('keuangan.pembatalan.index') }}"> Permintaan Pembatalan
                        Pembayaran </x-responsive-nav-link>
                    <x-responsive-nav-link href="{{ route('keuangan.laporan-pembayaran-mahasiswa') }}"> Laporan per
                        Mahasiswa </x-responsive-nav-link>
                @endif

                @if (in_array(Auth::user()->peran, ['admin', 'keuangan', 'kasir'], true))
                    <div class="border-t border-gray-200 my-2"></div>
                    <div class="px-4 py-2 text-xs text-gray-400 uppercase font-bold">Kasir</div>
                    <x-responsive-nav-link href="{{ route('keuangan.kasir') }}"> Pembayaran Langsung
                    </x-responsive-nav-link>
                    <x-responsive-nav-link href="{{ route('keuangan.riwayat-pembayaran') }}"> Riwayat Pembayaran
                    </x-responsive-nav-link>
                    <x-responsive-nav-link href="{{ route('keuangan.kuitansi-global') }}"> Kuitansi Global
                    </x-responsive-nav-link>
                    @if (Auth::user()->peran === 'kasir')
                        <x-responsive-nav-link href="{{ route('keuangan.laporan-pembayaran-mahasiswa') }}"> Laporan per
                            Mahasiswa </x-responsive-nav-link>
                    @endif
                @endif
            </div>

            <!-- Akun Mobile -->
            <div class="pt-4 pb-1 border-t border-gray-200">
                <div class="flex items-center px-4">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link href="{{ route('profile.show') }}"> Profile </x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}" x-data>
                        @csrf
                        <x-responsive-nav-link href="{{ route('logout') }}" @click.prevent="$root.submit();"> Log Out
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    @if (Auth::user()->peran === 'mahasiswa')
        <nav aria-label="Navigasi utama mahasiswa" class="fixed inset-x-0 bottom-0 z-50 border-t border-slate-200 bg-white/95 px-2 pt-2 shadow-[0_-8px_30px_rgba(15,23,42,0.10)] backdrop-blur sm:hidden" style="padding-bottom: max(0.5rem, env(safe-area-inset-bottom));">
            <div class="mx-auto grid max-w-md grid-cols-4">
                <a href="{{ route('dashboard') }}" class="flex min-h-[62px] flex-col items-center justify-center gap-1 rounded-xl px-1 text-[10px] font-bold transition {{ request()->routeIs('dashboard') ? 'text-indigo-700' : 'text-slate-500' }}">
                    <span class="flex h-8 w-12 items-center justify-center rounded-full {{ request()->routeIs('dashboard') ? 'bg-indigo-100' : '' }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                    </span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('mahasiswa.tagihan') }}" class="flex min-h-[62px] flex-col items-center justify-center gap-1 rounded-xl px-1 text-[10px] font-bold transition {{ request()->routeIs('mahasiswa.tagihan') ? 'text-indigo-700' : 'text-slate-500' }}">
                    <span class="flex h-8 w-12 items-center justify-center rounded-full {{ request()->routeIs('mahasiswa.tagihan') ? 'bg-indigo-100' : '' }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h3"/></svg>
                    </span>
                    <span>Tagihan</span>
                </a>

                <a href="{{ route('dashboard') }}#menu-akademik" class="flex min-h-[62px] flex-col items-center justify-center gap-1 rounded-xl px-1 text-[10px] font-bold text-slate-500 transition">
                    <span class="flex h-8 w-12 items-center justify-center rounded-full">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg>
                    </span>
                    <span>Akademik</span>
                </a>

                <a href="{{ route('profile.show') }}" class="flex min-h-[62px] flex-col items-center justify-center gap-1 rounded-xl px-1 text-[10px] font-bold transition {{ request()->routeIs('profile.show') ? 'text-indigo-700' : 'text-slate-500' }}">
                    <span class="flex h-8 w-12 items-center justify-center rounded-full {{ request()->routeIs('profile.show') ? 'bg-indigo-100' : '' }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0"/></svg>
                    </span>
                    <span>Profil</span>
                </a>
            </div>
        </nav>
    @endif
</div>
