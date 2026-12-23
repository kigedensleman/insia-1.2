<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>INSIA Indramayu - Portal Terpadu</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,800&display=swap" rel="stylesheet" />
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50 selection:bg-indigo-500 selection:text-white">
    
    <!-- Navbar Sederhana -->
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-2">
                    <!-- Logo Simulasi -->
                    <div class="w-10 h-10 bg-indigo-600 rounded-lg flex items-center justify-center shadow-lg">
                        <span class="text-white font-black text-xl">I</span>
                    </div>
                    <span class="font-extrabold text-xl tracking-tight text-gray-800">INSIA <span class="text-indigo-600">INDRAMAYU</span></span>
                </div>
                
                <div class="flex gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-gray-700 hover:text-indigo-600 transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="px-5 py-2 bg-indigo-600 text-white rounded-full text-sm font-bold shadow-md hover:bg-indigo-700 transition transform hover:scale-105">Masuk ke Sistem</a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <main>
        <div class="relative isolate overflow-hidden bg-white">
            <svg class="absolute inset-0 -z-10 h-full w-full stroke-gray-200 [mask-image:radial-gradient(100%_100%_at_top_right,white,transparent)]" aria-hidden="true">
                <defs>
                    <pattern id="0787a7c5-978c-4f66-83c7-11c213f99cb7" width="200" height="200" x="50%" y="-1" patternUnits="userSpaceOnUse">
                        <path d="M.5 200V.5H200" fill="none" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" stroke-width="0" fill="url(#0787a7c5-978c-4f66-83c7-11c213f99cb7)" />
            </svg>
            <div class="mx-auto max-w-7xl px-6 pb-24 pt-10 sm:pb-32 lg:flex lg:px-8 lg:py-24">
                <div class="mx-auto max-w-2xl lg:mx-0 lg:max-w-xl lg:flex-shrink-0 lg:pt-8">
                    <div class="mt-24 sm:mt-32 lg:mt-16">
                        <a href="#" class="inline-flex space-x-6">
                            <span class="rounded-full bg-indigo-600/10 px-3 py-1 text-sm font-semibold leading-6 text-indigo-600 ring-1 ring-inset ring-indigo-600/10">Sistem Informasi Terpadu</span>
                        </a>
                    </div>
                    <h1 class="mt-10 text-4xl font-extrabold tracking-tight text-gray-900 sm:text-6xl">
                        Membangun Masa Depan Bersama <span class="text-indigo-600">INSIA Indramayu</span>
                    </h1>
                    <p class="mt-6 text-lg leading-8 text-gray-600">
                        Selamat datang di portal akademik dan keuangan resmi INSIA Indramayu. Akses data mahasiswa, kelola administrasi keuangan, dan pantau perkembangan akademik dalam satu platform yang aman dan terintegrasi.
                    </p>
                    <div class="mt-10 flex items-center gap-x-6">
                        <a href="{{ route('login') }}" class="rounded-md bg-indigo-600 px-6 py-3 text-lg font-bold text-white shadow-lg hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition">Mulai Sekarang</a>
                        <a href="#fitur" class="text-sm font-bold leading-6 text-gray-900">Pelajari Fitur <span aria-hidden="true">→</span></a>
                    </div>
                </div>
                <div class="mx-auto mt-16 flex max-w-2xl sm:mt-24 lg:ml-10 lg:mr-0 lg:mt-0 lg:max-w-none lg:flex-none xl:ml-32">
                    <div class="max-w-3xl flex-none sm:max-w-5xl lg:max-w-none">
                        <!-- Gambar Ilustrasi Pendidikan (Placeholder) -->
<img src="https://images.pexels.com/photos/35865693/pexels-photo-35865693.jpeg?_gl=1*1hbxxlp*_ga*MTEyMjU1NzcxOC4xNzc5MzQ3MjA0*_ga_8JE65Q40S6*czE3NzkzNDcyMDQkbzEkZzEkdDE3NzkzNDc0MzgkajU5JGwwJGgw" 
     alt="App screenshot" 
     class="w-full max-w-2xl rounded-2xl shadow-2xl">                    </div>
                </div>
            </div>
        </div>

        <!-- Section Fitur -->
        <div id="fitur" class="bg-gray-50 py-24 sm:py-32">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mx-auto max-w-2xl lg:text-center">
                    <h2 class="text-base font-semibold leading-7 text-indigo-600 uppercase">Layanan Kami</h2>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Semua Kebutuhan Kampus dalam Satu Genggaman</p>
                </div>
                <div class="mx-auto mt-16 max-w-2xl sm:mt-20 lg:mt-24 lg:max-w-4xl">
                    <dl class="grid max-w-xl grid-cols-1 gap-x-8 gap-y-10 lg:max-w-none lg:grid-cols-2 lg:gap-y-16">
                        <!-- Fitur 1 -->
                        <div class="relative pl-16">
                            <dt class="text-base font-bold leading-7 text-gray-900 uppercase italic">
                                <div class="absolute left-0 top-0 flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-600">
                                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor font-bold"><path d="M12 14l9-5-9-5-9 5 9 5z"/><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.052 0 0012 20.055a11.952 11.052 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                                </div>
                                Portal Akademik
                            </dt>
                            <dd class="mt-2 text-base leading-7 text-gray-600">Manajemen data mahasiswa, program studi, dan perkembangan studi mahasiswa yang terorganisir.</dd>
                        </div>
                        <!-- Fitur 2 -->
                        <div class="relative pl-16">
                            <dt class="text-base font-bold leading-7 text-gray-900 uppercase italic">
                                <div class="absolute left-0 top-0 flex h-10 w-10 items-center justify-center rounded-lg bg-green-600">
                                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor font-bold"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                Sistem Keuangan
                            </dt>
                            <dd class="mt-2 text-base leading-7 text-gray-600">Transparansi pembayaran SPP/UKT, tagihan otomatis, dan pencatatan kas umum kampus yang akurat.</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p class="font-bold text-xl mb-4 text-indigo-400">INSIA INDRAMAYU</p>
            <p class="text-gray-400 text-sm max-w-md mx-auto mb-8">Institut Terkemuka di Indramayu untuk Mencetak Generasi Unggul dan Berakhlakul Karimah.</p>
            <div class="border-t border-gray-800 pt-8 text-gray-500 text-xs uppercase tracking-widest">
                &copy; {{ date('Y') }} INSIA Indramayu. All Rights Reserved.
            </div>
        </div>
    </footer>
</body>
</html>