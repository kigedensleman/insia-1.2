<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow sm:rounded-lg">
            <h2 class="font-bold text-lg mb-4 italic">Kelola Kategori Kas Umum</h2>
            
         <div class="flex gap-4 mb-6">
    <input type="text" wire:model="nama_kategori" placeholder="Nama Kategori..." class="w-full rounded border-gray-300">
    
    <select wire:model="jenis" class="rounded border-gray-300">
        <option value="keluar">UNTUK PENGELUARAN</option>
        <option value="masuk">UNTUK PEMASUKAN</option>
    </select>

    <button wire:click="simpan" class="bg-blue-600 text-white px-6 py-2 rounded font-bold">
        {{ $id_edit ? 'UPDATE' : 'SIMPAN' }}
    </button>
</div>
<!-- Alert Pesan Sukses (Hijau) -->
@if (session()->has('pesan'))
    <div class="mb-4 bg-green-100 border-l-4 border-green-500 p-4 text-green-700 shadow-sm">
        {{ session('pesan') }}
    </div>
@endif

<!-- Alert Pesan Gagal/Peringatan (Merah) - TAMBAHKAN INI -->
@if (session()->has('error'))
    <div class="mb-4 bg-red-100 border-l-4 border-red-500 p-4 text-red-700 shadow-sm flex items-center">
        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
        </svg>
        <span class="font-bold">{{ session('error') }}</span>
    </div>
@endif

            <table class="w-full border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2 border">Nama Kategori</th>
                        <th class="p-2 border text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($daftar_kategori as $k)
                    <tr>
                        <td class="p-2 border">{{ $k->nama_kategori }}</td>
                        <td class="p-2 border text-center">
                            <button wire:click="edit({{ $k->id }})" class="text-blue-600 mr-2 underline">Edit</button>
                            <button wire:click="hapus({{ $k->id }})" wire:confirm="Hapus kategori ini?" class="text-red-600 underline">Hapus</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>