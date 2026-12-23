<div>
    @include('livewire.keuangan.navigasi-tagihan', ['tabAktif' => 'perorangan'])
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Pesan Sukses -->
            @if (session()->has('pesan'))
                <div class="bg-green-100 border-l-4 border-green-500 p-4 mb-6 text-green-800 shadow-sm">
                    {{ session('pesan') }}
                </div>
            @endif

            <!-- Pesan Error / Duplikat -->
            @if (session()->has('error'))
                <div class="bg-red-100 border-l-4 border-red-500 p-4 mb-6 text-red-800 shadow-sm">
                    <div class="flex items-center font-bold">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ session('error') }}
                    </div>
                </div>
            @endif
            <div class="bg-white p-6 shadow-xl sm:rounded-lg">
                <h2 class="text-xl font-bold mb-6 text-gray-800 border-b pb-2">Buat Tagihan Perorangan</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                    <div class="bg-gray-50 p-6 rounded-lg shadow-inner">

                        <!-- INPUT DENGAN NAVIGASI KEYBOARD -->
                        <div class="mb-4 relative">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Cari Mahasiswa (NIM atau
                                Nama)</label>
                            <div class="relative">
                                <input type="text" wire:model.live="cari_mahasiswa"
                                    wire:keydown.arrow-down="pilihBerikutnya" wire:keydown.arrow-up="pilihSebelumnya"
                                    wire:keydown.enter.prevent="pilihEnter"
                                    wire:keydown.escape="$set('hasil_pencarian', [])"
                                    placeholder="Ketik lalu gunakan panah ↓ ↑ dan Enter"
                                    class="w-full rounded border-gray-300 focus:ring-blue-500 @if ($mahasiswa_id) bg-blue-50 border-blue-400 font-bold @endif">

                                @if ($mahasiswa_id)
                                    <button wire:click="$set('mahasiswa_id', null); $set('cari_mahasiswa', '')"
                                        class="absolute right-2 top-2 text-red-500">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                @endif
                            </div>

                            <!-- HASIL PENCARIAN -->
                            @if (!empty($hasil_pencarian))
                                <div
                                    class="absolute z-10 w-full bg-white mt-1 border rounded-md shadow-lg overflow-hidden">
                                    @foreach ($hasil_pencarian as $index => $mhs)
                                        <div wire:click="pilihMahasiswa({{ $mhs['id'] }}, '{{ $mhs['nama_lengkap'] }}')"
                                            class="p-3 cursor-pointer border-b last:border-b-0 transition
                                     {{ $index_aktif === $index ? 'bg-blue-600 text-white' : 'hover:bg-gray-100' }}">
                                            <div class="font-bold">{{ $mhs['nama_lengkap'] }}</div>
                                            <div
                                                class="text-xs {{ $index_aktif === $index ? 'text-blue-100' : 'text-gray-500' }}">
                                                {{ $mhs['nim'] }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if ($mahasiswa_id)
                                <span class="text-xs text-blue-600 font-bold mt-1 block">✓ Terpilih:
                                    {{ $nama_mahasiswa_terpilih }}</span>
                            @endif
                        </div>

                        <!-- KATEGORI -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Jenis Tagihan</label>
                            <select wire:model="kategori_id" class="w-full rounded border-gray-300">
                                <option value="">-- Pilih Jenis Biaya --</option>
                                @foreach ($daftar_kategori as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->nama_kategori }} (Rp
                                        {{ number_format($kat->nominal) }})</option>
                                @endforeach
                            </select>
                        </div>

                        <button wire:click="simpan" wire:loading.attr="disabled"
                            class="w-full bg-indigo-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-indigo-700 shadow-md transition disabled:bg-gray-400 disabled:cursor-not-allowed">

                            <!-- Muncul saat sedang proses -->
                            <span wire:loading wire:target="simpan">
                                ⏳ Menyimpan data...
                            </span>

                            <!-- Muncul saat keadaan normal -->
                            <span wire:loading.remove wire:target="simpan">
                                Tambahkan Tagihan
                            </span>
                        </button>
                    </div>

                    <div class="bg-blue-50 p-6 rounded-lg text-sm text-blue-800">
                        <h4 class="font-bold mb-2">Tips Keyboard:</h4>
                        <ul class="list-disc ml-5 space-y-1">
                            <li>Ketik minimal 2 karakter untuk mencari.</li>
                            <li>Tekan <strong>Panah Bawah (↓)</strong> atau <strong>Atas (↑)</strong> untuk memilih
                                nama.
                            </li>
                            <li>Tekan <strong>Enter</strong> untuk mengonfirmasi pilihan.</li>
                            <li>Tekan <strong>Esc</strong> untuk menutup daftar pencarian.</li>
                        </ul>
                    </div>
                </div>
                <!-- TABEL RIWAYAT -->
                <h3 class="font-bold text-gray-700 mb-3 uppercase tracking-wider text-sm">Riwayat Tagihan Terbaru</h3>
                <div class="overflow-x-auto rounded-lg border border-gray-200">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-700 border-b">
                            <tr>
                                <th class="p-4">Mahasiswa</th>
                                <th class="p-4">Kategori</th>
                                <th class="p-4 text-right">Total</th>
                                <th class="p-4 text-right">Sisa</th>
                                <th class="p-4 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayat_tagihan as $r)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="p-4 italic">
                                        <span
                                            class="font-bold text-gray-900 not-italic">{{ $r->mahasiswa->nama_lengkap }}</span><br>
                                        {{ $r->mahasiswa->nim }}
                                    </td>
                                    <td class="p-4 font-medium text-gray-700">{{ $r->kategori->nama_kategori }}</td>
                                    <td class="p-4 text-right font-bold">Rp {{ number_format($r->total_harus_bayar) }}
                                    </td>
                                    <td class="p-4 text-right font-bold text-red-600">Rp
                                        {{ number_format($r->sisa_nominal) }}</td>
                                    <td class="p-4 text-center">
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-bold {{ $r->status == 'lunas' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                            {{ strtoupper(str_replace('_', ' ', $r->status)) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-4 text-center text-gray-500">Belum ada data tagihan
                                        perorangan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $riwayat_tagihan->links() }}</div>
            </div>
        </div>
    </div>
</div>
