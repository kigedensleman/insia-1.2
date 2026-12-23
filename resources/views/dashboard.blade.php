<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pusat Kendali Keuangan & Akademik') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @php
                // 1. Penerimaan mahasiswa yang masih berstatus tercatat di BKU
                $pendapatanMahasiswa = \App\Models\KasUmum::where('jenis', 'masuk')
                    ->whereNotNull('tagihan_mahasiswa_id')
                    ->where('status', 'tercatat')
                    ->sum('nominal');

                // 2. Logika Kas Umum (Pemasukan Lain & Pengeluaran)
                $kasMasuk = \App\Models\KasUmum::where('jenis', 'masuk')
                    ->whereNull('tagihan_mahasiswa_id')
                    ->where('status', 'tercatat')
                    ->sum('nominal');
                $kasKeluar = \App\Models\KasUmum::where('jenis', 'keluar')
                    ->where('status', 'tercatat')
                    ->sum('nominal');

                // 3. Saldo Bersih Kampus
                $saldoBersih = ($pendapatanMahasiswa + $kasMasuk) - $kasKeluar;
                
                // 4. Data Mahasiswa (Untuk Peringatan)
                $mhs = \App\Models\Mahasiswa::where('user_id', Auth::id())->first();
            @endphp

            <!-- AREA MAHASISWA: PERINGATAN TUNGGAKAN -->
            @if(Auth::user()->peran == 'mahasiswa')
                @if($mhs && $mhs->punyaTunggakan())
                    <div class="mb-8 bg-red-600 text-white p-6 rounded-lg shadow-xl flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-bold">⚠️ PERHATIAN: AKSES TERBATAS</h3>
                            <p>Anda masih memiliki tagihan yang belum dibayar. Mohon segera melunasi untuk membuka fitur akademik.</p>
                        </div>
                        <a href="{{ route('mahasiswa.tagihan') }}" class="bg-white text-red-600 px-4 py-2 rounded font-bold">Bayar Sekarang</a>
                    </div>
                @endif
            @endif

            <!-- AREA PIMPINAN/ADMIN: RINGKASAN SALDO GLOBAL -->
            @if(Auth::user()->peran == 'admin' || Auth::user()->peran == 'keuangan')
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                
                <!-- Card Saldo Akhir (Paling Penting) -->
                <div class="md:col-span-4 bg-gradient-to-r from-indigo-600 to-blue-700 p-8 rounded-2xl shadow-2xl text-white">
                    <p class="text-sm opacity-80 uppercase tracking-widest font-bold">Total Saldo Bersih Kampus Saat Ini</p>
                    <h3 class="text-5xl font-black mt-2">Rp {{ number_format($saldoBersih) }}</h3>
                    <p class="mt-4 text-xs opacity-70 italic">*Saldo dihitung dari (Pembayaran Mahasiswa + Pemasukan Kas Umum) - Pengeluaran</p>
                </div>

                <!-- Detail 1: Uang dari Mahasiswa -->
                <div class="bg-white p-6 rounded-xl shadow border-b-4 border-green-500">
                    <p class="text-xs text-gray-400 font-bold uppercase">Penerimaan Mahasiswa (Bruto)</p>
                    <h4 class="text-xl font-bold text-green-600 mt-1">Rp {{ number_format($pendapatanMahasiswa) }}</h4>
                </div>

                <!-- Detail 2: Pemasukan Lain -->
                <div class="bg-white p-6 rounded-xl shadow border-b-4 border-blue-400">
                    <p class="text-xs text-gray-400 font-bold uppercase">Pemasukan Lain (Kas)</p>
                    <h4 class="text-xl font-bold text-blue-600 mt-1">Rp {{ number_format($kasMasuk) }}</h4>
                </div>

                <!-- Detail 3: Total Pengeluaran -->
                <div class="bg-white p-6 rounded-xl shadow border-b-4 border-red-500">
                    <p class="text-xs text-gray-400 font-bold uppercase">Total Pengeluaran</p>
                    <h4 class="text-xl font-bold text-red-600 mt-1">Rp {{ number_format($kasKeluar) }}</h4>
                </div>

                <!-- Detail 4: Total Mahasiswa -->
                <div class="bg-white p-6 rounded-xl shadow border-b-4 border-gray-400">
                    <p class="text-xs text-gray-400 font-bold uppercase">Mahasiswa Aktif</p>
                    <h4 class="text-xl font-bold text-gray-800 mt-1">{{ \App\Models\Mahasiswa::count() }} Orang</h4>
                </div>

            </div>
            @endif

            <!-- KONTEN DASHBOARD UMUM -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8">
                <div class="flex items-center gap-4 mb-6">
                    <div class="p-3 bg-indigo-100 rounded-full text-indigo-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Informasi Akun</h3>
                        <p class="text-sm text-gray-500">Anda masuk sebagai {{ Auth::user()->name }} ({{ Auth::user()->peran }})</p>
                    </div>
                </div>
                <hr class="mb-6">
                <p class="text-gray-600 leading-relaxed">
                    Gunakan navigasi di atas untuk mengakses modul yang Anda butuhkan. Sistem ini mencatat seluruh transaksi secara real-time. Jika terdapat kendala pada data, silakan hubungi Administrator IT.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
