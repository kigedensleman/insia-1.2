<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-xl sm:rounded-lg">
            <h2 class="text-2xl font-bold mb-4 text-gray-800">
                {{ $prodi_id ? 'Ubah Program Studi' : 'Kelola Program Studi' }}
            </h2>

            <!-- Pesan Sukses -->
            @if (session()->has('pesan'))
                <div class="mb-4 text-green-700 p-3 bg-green-100 rounded border border-green-200 font-bold">
                    {{ session('pesan') }}
                </div>
            @endif

            <!-- Pesan Gagal/Error -->
            @if (session()->has('error'))
                <div class="mb-4 bg-red-100 border-l-4 border-red-500 p-4 text-red-700 font-bold shadow-sm flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Form Input -->
            <div class="flex flex-col md:flex-row gap-4 mb-8 bg-gray-50 p-4 rounded-lg border">
                <div class="w-full md:w-1/4">
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Kode Prodi</label>
                    <input type="text" wire:model="kode_prodi" 
                           placeholder="Contoh: TI" 
                           {{ $is_used ? 'readonly' : '' }}
                           class="w-full rounded border-gray-300 {{ $is_used ? 'bg-gray-100 cursor-not-allowed' : '' }} focus:ring-indigo-500">
                    @if($is_used)
                        <span class="text-[10px] text-orange-600 font-bold italic">* Kode tidak bisa diubah karena sudah ada mahasiswa.</span>
                    @endif
                </div>

                <div class="w-full md:w-2/4">
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Nama Program Studi</label>
                    <input type="text" wire:model="nama_prodi" 
                           placeholder="Nama Program Studi" 
                           class="w-full rounded border-gray-300 focus:ring-indigo-500">
                </div>

                <div class="w-full md:w-1/4 flex items-end gap-2">
                    <button wire:click="simpan" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded font-bold shadow-md transition">
                        {{ $prodi_id ? 'UPDATE' : 'SIMPAN' }}
                    </button>
                    @if($prodi_id)
                        <button wire:click="batal" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded font-bold transition">
                            BATAL
                        </button>
                    @endif
                </div>
            </div>
            
            <!-- Tabel Data -->
            <div class="overflow-x-auto border rounded-lg">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-gray-800 text-white">
                            <th class="p-3">Kode</th>
                            <th class="p-3">Nama Program Studi</th>
                            <th class="p-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($daftar_prodi as $p)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-3 font-mono font-bold text-blue-600">{{ $p->kode_prodi }}</td>
                            <td class="p-3 font-semibold">{{ $p->nama_prodi }}</td>
                            <td class="p-3 text-center">
                                <button wire:click="edit({{ $p->id }})" class="text-indigo-600 hover:text-indigo-900 font-bold mr-4">Edit</button>
                                <button wire:click="hapus({{ $p->id }})" 
                                        wire:confirm="Yakin ingin menghapus Prodi ini?"
                                        class="text-red-600 hover:text-red-900 font-bold">Hapus</button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="p-4 text-center text-gray-500 italic">Belum ada data program studi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $daftar_prodi->links() }}</div>
        </div>
    </div>
</div>