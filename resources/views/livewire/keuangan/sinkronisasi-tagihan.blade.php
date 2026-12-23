<div>
    @include('livewire.keuangan.navigasi-tagihan', ['tabAktif' => 'sinkronisasi'])
    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @if (session()->has('pesan'))
                <div class="mb-4 border-l-4 border-green-500 bg-green-50 p-4 text-green-800">{{ session('pesan') }}</div>
            @endif
            @if (session()->has('error'))
                <div class="mb-4 border-l-4 border-red-500 bg-red-50 p-4 text-red-800">{{ session('error') }}</div>
            @endif

            <section class="rounded-lg bg-white p-6 shadow-sm">
                <div class="max-w-3xl">
                    <h2 class="text-xl font-bold text-gray-900">Sinkronisasi Tagihan</h2>
                    <p class="mt-2 text-sm text-gray-600">
                        Sesuaikan nominal dan cakupan tagihan dengan aturan kategori saat ini. Tagihan yang sudah
                        dibayar,
                        memiliki pembayaran aktif, bukti bayar, atau pengajuan pembayaran akan dilewati. Tagihan yang
                        angkatannya tidak lagi sesuai akan diarsipkan, bukan dihapus permanen.
                    </p>
                    <p class="mt-2 text-sm font-medium text-gray-700">Fitur ini hanya menyesuaikan tagihan yang sudah ada
                        dan
                        tidak membuat tagihan baru.</p>
                    <button wire:click="pratinjau" wire:loading.attr="disabled" wire:target="pratinjau,sinkronkan"
                        class="mt-5 rounded bg-indigo-700 px-4 py-2 font-semibold text-white hover:bg-indigo-800 disabled:opacity-50">
                        <span wire:loading.remove wire:target="pratinjau">Pratinjau Sinkronisasi</span>
                        <span wire:loading wire:target="pratinjau">Memeriksa...</span>
                    </button>
                </div>

                @if ($ringkasan)
                    <div class="mt-6 grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-6">
                        @foreach ([
        'diperiksa' => 'Tagihan utuh',
        'diperbarui' => $pratinjauSiap ? 'Akan diperbarui' : 'Diperbarui',
        'diarsipkan' => $pratinjauSiap ? 'Akan diarsipkan' : 'Diarsipkan',
        'tetap' => 'Sudah sesuai',
        'konfigurasi_tidak_valid' => 'Aturan belum lengkap',
        'terlindungi' => 'Dilindungi',
    ] as $key => $label)
                            <div class="border border-gray-200 p-3">
                                <div class="text-xs font-medium text-gray-500">{{ $label }}</div>
                                <div class="mt-1 text-xl font-bold text-gray-900">{{ number_format($ringkasan[$key]) }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($contohPerubahan)
                        <div class="mt-6 overflow-x-auto">
                            <h3 class="mb-2 font-semibold text-gray-900">Rincian perubahan (maksimal 20)</h3>
                            <table class="w-full border-collapse text-left text-sm">
                                <thead class="bg-gray-50 text-gray-600">
                                    <tr>
                                        <th class="border p-2">Mahasiswa</th>
                                        <th class="border p-2">Kategori</th>
                                        <th class="border p-2">Tindakan</th>
                                        <th class="border p-2 text-right">Nominal saat ini</th>
                                        <th class="border p-2 text-right">Nominal aturan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($contohPerubahan as $item)
                                        <tr>
                                            <td class="border p-2">{{ $item['mahasiswa'] }} <span
                                                    class="text-gray-500">({{ $item['nim'] }})</span></td>
                                            <td class="border p-2">{{ $item['kategori'] }}</td>
                                            <td class="border p-2">
                                                {{ $item['aksi'] === 'arsipkan' ? 'Arsipkan' : ($item['aksi'] === 'perbarui' ? 'Perbarui' : 'Lewati') }}
                                                @if ($item['alasan'])
                                                    <span
                                                        class="block text-xs text-gray-500">{{ $item['alasan'] }}</span>
                                                @endif
                                            </td>
                                            <td class="border p-2 text-right">Rp
                                                {{ number_format($item['nominal_lama'], 0, ',', '.') }}</td>
                                            <td class="border p-2 text-right">
                                                {{ $item['nominal_baru'] === null ? '-' : 'Rp ' . number_format($item['nominal_baru'], 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    @if ($pratinjauSiap && $ringkasan['diperbarui'] + $ringkasan['diarsipkan'] > 0)
                        <button wire:click="sinkronkan"
                            wire:confirm="Jalankan sinkronisasi sesuai pratinjau? Tagihan yang tidak utuh tetap dilindungi."
                            wire:loading.attr="disabled" wire:target="pratinjau,sinkronkan"
                            class="mt-5 rounded bg-red-700 px-4 py-2 font-semibold text-white hover:bg-red-800 disabled:opacity-50">
                            <span wire:loading.remove wire:target="sinkronkan">Jalankan Sinkronisasi</span>
                            <span wire:loading wire:target="sinkronkan">Menyinkronkan...</span>
                        </button>
                    @endif
                @endif
            </section>
        </div>
    </div>
</div>
