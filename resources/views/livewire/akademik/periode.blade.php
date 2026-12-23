<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        
        <!-- FORM INPUT -->
        <div class="bg-white p-6 shadow sm:rounded-lg">
            <h2 class="font-black text-lg mb-4 uppercase text-gray-700">
                {{ $is_edit ? '✏️ Edit Periode Akademik' : '➕ Tambah Periode Akademik' }}
            </h2>

            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Tahun Ajaran</label>
                        <input type="text" wire:model="tahun_ajaran" placeholder="Contoh: 2024/2025" 
                               class="w-full rounded-lg border-gray-300 focus:ring-blue-500 py-2">
                        @error('tahun_ajaran') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Semester Kampus</label>
                        <select wire:model="semester_kampus" class="w-full rounded-lg border-gray-300 focus:ring-blue-500 py-2">
                            <option value="">Pilih Semester</option>
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                        <p class="mt-1 text-[10px] text-gray-500">Semester akademik kampus yang sedang berjalan.</p>
                        @error('semester_kampus') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex gap-2">
                        <button wire:click="simpan" class="{{ $is_edit ? 'bg-orange-600' : 'bg-blue-600' }} text-white px-6 py-2 rounded-lg font-bold flex-1 uppercase text-xs shadow-md transition">
                            {{ $is_edit ? 'Update' : 'Simpan' }}
                        </button>
                        @if($is_edit)
                            <button wire:click="batal" class="bg-gray-500 text-white px-4 py-2 rounded-lg font-bold uppercase text-xs shadow-md transition">
                                Batal
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Pesan Flash -->
            <div class="mt-4">
                @if (session()->has('pesan'))
                    <div class="bg-green-100 border-l-4 border-green-500 p-2 text-green-700 text-xs font-bold">{{ session('pesan') }}</div>
                @endif
                @if (session()->has('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 p-2 text-red-700 text-xs font-bold">{{ session('error') }}</div>
                @endif
            </div>
        </div>

        <!-- DAFTAR TABEL -->
        <div class="bg-white p-6 shadow sm:rounded-lg">
            <h2 class="font-black text-lg mb-4 uppercase text-gray-700">Daftar Seluruh Periode</h2>
            <div class="overflow-x-auto rounded-lg border border-gray-200">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-800 text-white uppercase text-[10px] tracking-widest">
                        <tr>
                            <th class="p-4">Tahun Ajaran</th>
                            <th class="p-4">Semester Kampus</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($daftar_periode as $p)
                        <tr class="{{ $p->status ? 'bg-green-50' : 'bg-white' }} hover:bg-gray-50 transition">
                            <td class="p-4 font-bold text-gray-700 uppercase">{{ $p->tahun_ajaran }}</td>
                            <td class="p-4 text-gray-600">{{ $p->semester }}</td>
                            <td class="p-4 text-center">
                                @if($p->status)
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full font-black text-[10px] border border-green-300">AKTIF</span>
                                @else
                                    <button wire:click="setAktif({{ $p->id }})" class="text-blue-600 text-[10px] font-bold hover:underline">AKTIFKAN</button>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                <div class="flex justify-center gap-4">
                                    <button wire:click="edit({{ $p->id }})" class="text-indigo-600 font-bold text-xs uppercase hover:underline">Edit</button>
                                    <button wire:click="hapus({{ $p->id }})" 
                                            wire:confirm="Hapus periode ini?"
                                            class="text-red-500 font-bold text-xs uppercase hover:underline">Hapus</button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
