<div>
    @include('livewire.keuangan.navigasi-tagihan', ['tabAktif' => 'massal'])
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Pesan Sukses (Warna Hijau) -->
            @if (session()->has('pesan'))
                <div class="bg-green-100 border-l-4 border-green-500 p-4 mb-4 text-green-800 shadow-sm">
                    {{ session('pesan') }}
                </div>
            @endif

            <!-- Pesan Error/Gagal (Warna Merah) -->
            @if (session()->has('error'))
                <div class="bg-red-100 border-l-4 border-red-500 p-4 mb-4 text-red-800 shadow-sm">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-bold">{{ session('error') }}</span>
                    </div>
                </div>
            @endif
            <div class="bg-white p-6 shadow-xl sm:rounded-lg">
                <h2 class="text-xl font-bold mb-4">Pembuatan Tagihan Massal</h2>

                @if (session()->has('pesan'))
                    <div class="bg-green-100 p-3 mb-4 text-green-800 rounded">{{ session('pesan') }}</div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 bg-gray-50 p-4 rounded mb-6">
                    <div>
                        <label>Pilih Jenis Tagihan</label>
                        <select wire:model="kategori_id" class="w-full rounded border-gray-300">
                            <option value="">-- Pilih --</option>
                            @foreach ($daftar_kategori as $kat)
                                <option value="{{ $kat->id }}">{{ $kat->nama_kategori }} (Rp
                                    {{ number_format($kat->nominal) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Angkatan Mahasiswa</label>
                        <select wire:model="angkatan_target" class="w-full rounded border-gray-300">
                            <option value="">-- Pilih Angkatan --</option>
                            <option value="semua">Semua Angkatan yang Sesuai</option>
                            @foreach ($daftar_angkatan as $ang)
                                <option value="{{ $ang->angkatan }}">{{ $ang->angkatan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button wire:click="generateTagihan" wire:loading.attr="disabled"
                            class="bg-red-600 text-white px-4 py-2 rounded shadow hover:bg-red-700 disabled:bg-gray-400 disabled:cursor-not-allowed">

                            <!-- Muncul saat sedang proses -->
                            <span wire:loading wire:target="generateTagihan">
                                ⏳ Sedang Memproses...
                            </span>

                            <!-- Muncul saat keadaan normal -->
                            <span wire:loading.remove wire:target="generateTagihan">
                                Buat Tagihan Sekarang
                            </span>
                        </button>
                    </div>
                </div>

                <h3 class="font-bold mb-2">Daftar Tagihan Terkini</h3>
                <table class="w-full border text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-2 border">Mahasiswa</th>
                            <th class="p-2 border">Jenis</th>
                            <th class="p-2 border">Total Kewajiban</th>
                            <th class="p-2 border">Sudah Dibayar</th>
                            <th class="p-2 border">Sisa</th>
                            <th class="p-2 border">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftar_tagihan as $t)
                            <tr>
                                <td class="p-2 border">{{ $t->mahasiswa->nama_lengkap }} ({{ $t->mahasiswa->nim }})</td>
                                <td class="p-2 border">{{ $t->kategori->nama_kategori }}</td>
                                <td class="p-2 border text-right font-bold">Rp
                                    {{ number_format($t->total_harus_bayar) }}
                                </td>
                                <td class="p-2 border text-right text-green-700">Rp
                                    {{ number_format($t->total_dibayar) }}
                                </td>
                                <td class="p-2 border text-right text-red-700">Rp {{ number_format($t->sisa_nominal) }}
                                </td>
                                <td class="p-2 border text-center">
                                    <span
                                        class="px-2 py-1 rounded text-xs {{ $t->status == 'lunas' ? 'bg-green-200' : 'bg-yellow-200' }}">
                                        {{ $t->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $daftar_tagihan->links() }}</div>
            </div>
        </div>
    </div>
</div>
