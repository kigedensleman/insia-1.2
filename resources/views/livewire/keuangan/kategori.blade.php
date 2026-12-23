<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-xl sm:rounded-lg">
            <h2 class="text-xl font-bold mb-4 text-gray-800 border-b pb-2 uppercase tracking-wide">
                {{ $id_edit ? 'Ubah Jenis Biaya' : 'Pengaturan Jenis Biaya (Kategori)' }}
            </h2>

            <!-- AREA FORM -->
            <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 mb-8 shadow-inner">
                
                <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                    
                    <!-- Kolom 1: Nama Tagihan -->
                    <div>
                        <label class="block text-xs font-black text-gray-600 uppercase mb-1">Nama Tagihan</label>
                        <input type="text" wire:model="nama_kategori" placeholder="Contoh: UKT" 
                               class="w-full rounded-lg border-gray-300 focus:ring-blue-500 py-2.5">
                        @error('nama_kategori') <span class="text-red-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-600 uppercase mb-1">Pola Penagihan</label>
                        <select wire:model.live="jenis_tagihan" class="w-full rounded-lg border-gray-300 focus:ring-blue-500 py-2.5 text-sm">
                            <option value="per_semester">Per Semester</option>
                            <option value="per_tahun">Per Tahun</option>
                            <option value="sekali">Sekali Selama Studi</option>
                            <option value="fleksibel">Fleksibel / Bisa Berulang</option>
                        </select>
                        @error('jenis_tagihan') <span class="text-red-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                    </div>

                    @if($jenis_tagihan === 'per_semester')
                    <div>
                        <label class="block text-xs font-black text-gray-600 uppercase mb-1">Default Jml. Semester</label>
                        <input type="number" min="1" wire:model="jumlah_semester" placeholder="Contoh: 8"
                               class="w-full rounded-lg border-gray-300 focus:ring-blue-500 py-2.5">
                        <p class="text-[10px] text-gray-400 mt-1">Dipakai saat pola per semester.</p>
                        @error('jumlah_semester') <span class="text-red-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                    </div>

                    @elseif($jenis_tagihan === 'per_tahun')
                    <div>
                        <label class="block text-xs font-black text-gray-600 uppercase mb-1">Jumlah Tahun</label>
                        <input type="number" min="1" wire:model.number.live="jumlah_tahun" placeholder="Contoh: 4"
                               class="w-full rounded-lg border-gray-300 focus:ring-blue-500 py-2.5">
                        <p class="text-[10px] text-gray-400 mt-1">Total kewajiban = nominal per tahun × jumlah tahun.</p>
                        @error('jumlah_tahun') <span class="text-red-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                    </div>
                    @endif
                    

            <!-- Bagian Dropdown Angkatan -->
            <div>
                <label class="block text-xs font-black text-gray-600 uppercase mb-1">Untuk Angkatan</label>
                <select wire:model="angkatans" multiple size="4" class="w-full rounded-lg border-gray-300 focus:ring-blue-500 text-sm">
                    @foreach($options_angkatan as $thn)
                        <option value="{{ $thn }}">{{ $thn }}</option>
                    @endforeach
                </select>
                <p class="text-[10px] text-gray-400 mt-1">Boleh pilih beberapa angkatan. Tekan Ctrl sambil memilih.</p>
                @error('angkatans') <span class="text-red-500 text-[10px] font-bold">{{ $message }}</span> @enderror
            </div>
                    
                    <!-- Kolom 3: Nominal -->
                    <div>
                        <label class="block text-xs font-black text-gray-600 uppercase mb-1">Nominal (Rp)</label>
                        <input type="number" wire:model="nominal" placeholder="0" 
                               class="w-full rounded-lg border-gray-300 focus:ring-blue-500 font-bold text-blue-600 py-2.5">
                        @error('nominal') <span class="text-red-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                    </div>

                </div>

                <!-- Tombol Aksi -->
                <div class="mt-6 flex gap-3">
                    <button wire:click="simpan" 
                            class="flex-1 {{ $id_edit ? 'bg-orange-600 hover:bg-orange-700' : 'bg-blue-600 hover:bg-blue-700' }} text-white py-3 rounded-lg font-black text-sm shadow-md transition-all uppercase tracking-widest">
                        {{ $id_edit ? 'Update Komponen Biaya' : 'Simpan Komponen Biaya' }}
                    </button>

                    @if($id_edit)
                        <button wire:click="batal" 
                                class="px-6 bg-gray-500 hover:bg-gray-600 text-white py-3 rounded-lg font-black text-sm shadow-md transition-all uppercase">
                            Batal
                        </button>
                    @endif
                </div>

            </div>

            <!-- Pesan Notifikasi -->
            @if (session()->has('pesan'))
                <div class="mb-6 bg-green-500 text-white p-3 rounded-lg text-sm font-bold shadow-lg">
                    ✅ {{ session('pesan') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="mb-6 bg-red-500 text-white p-3 rounded-lg text-sm font-bold shadow-lg">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <!-- TABEL DAFTAR KATEGORI -->
            <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-800 text-white uppercase text-[11px] tracking-widest">
                        <tr>
                            <th class="p-4">Nama Tagihan</th>
                            <th class="p-4 text-center">Angkatan</th>
                            <th class="p-4 text-center">Pola</th>
                            <th class="p-4 text-right">Nominal</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($daftar_kategori as $kat)
                        <tr class="hover:bg-blue-50 transition-colors {{ $id_edit == $kat->id ? 'bg-orange-50' : '' }}">
                            <td class="p-4 font-bold text-gray-800">{{ $kat->nama_kategori }}</td>
                            <td class="p-4 text-center">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black {{ $kat->angkatan ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $kat->angkatans->pluck('angkatan')->join(', ') ?: ($kat->angkatan ?? 'SEMUA') }}
                                </span>
                            </td>
                            <td class="p-4 text-center text-xs">
                                {{ str_replace('_', ' ', $kat->jenis_tagihan ?? 'per_semester') }}
                            </td>
                            <td class="p-4 text-right font-mono font-bold text-blue-600 text-base">
                                Rp {{ number_format($kat->nominal) }}
                            </td>
                            <td class="p-4 text-center">
                                <div class="flex justify-center gap-4">
                                    <button wire:click="edit({{ $kat->id }})" class="text-indigo-600 hover:text-indigo-900 font-black text-xs uppercase underline">
                                        Edit
                                    </button>
                                    <button wire:click="hapus({{ $kat->id }})" 
                                            wire:confirm="Yakin ingin menghapus kategori '{{ $kat->nama_kategori }}'?"
                                            class="text-red-500 hover:text-red-700 font-black text-xs uppercase underline">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="p-10 text-center text-gray-400 italic">Belum ada data biaya.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
