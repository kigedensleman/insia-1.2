<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-xl sm:rounded-lg">
            <h2 class="text-xl font-bold mb-4 text-gray-800 border-b pb-2 uppercase italic">Pengelolaan Pengguna & Hak Akses</h2>

            <!-- FORM INPUT -->
            <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 mb-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-black text-gray-600 uppercase mb-1">Nama Lengkap</label>
                        <input type="text" wire:model="name" class="w-full rounded-lg border-gray-300">
                        @error('name') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-600 uppercase mb-1">Email / Username</label>
                        <input type="email" wire:model="email" class="w-full rounded-lg border-gray-300">
                        @error('email') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-600 uppercase mb-1">Peran / Hak Akses</label>
                        <select wire:model="peran" class="w-full rounded-lg border-gray-300">
                            <option value="">-- Pilih --</option>
                            <option value="admin">Admin IT</option>
                            <option value="akademik">Staff Akademik</option>
                            <option value="keuangan">Staff Keuangan</option>
                            <option value="kasir">Kasir</option>
                            <option value="mahasiswa">Mahasiswa</option>
                            @if(in_array('superadmin', $pilihanPeran, true))
                                <option value="superadmin">Superadmin</option>
                            @endif
                        </select>
                        @error('peran') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-600 uppercase mb-1">Password {{ $is_edit ? '(Kosongkan jika tdk diubah)' : '' }}</label>
                        <input type="password" wire:model="password" class="w-full rounded-lg border-gray-300">
                        @error('password') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mt-4 flex gap-2">
                    <button wire:click="simpan" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold uppercase text-xs">
                        {{ $is_edit ? 'Update User' : 'Tambah User' }}
                    </button>
                    @if($is_edit)
                        <button wire:click="resetInput" class="bg-gray-500 text-white px-6 py-2 rounded-lg font-bold uppercase text-xs">Batal</button>
                    @endif
                </div>
            </div>

            @if(session()->has('pesan')) <div class="bg-green-500 text-white p-3 rounded mb-4 text-xs font-bold">{{ session('pesan') }}</div> @endif
            @if(session()->has('error')) <div class="bg-red-500 text-white p-3 rounded mb-4 text-xs font-bold">{{ session('error') }}</div> @endif

            <!-- TABEL USER -->
            <div class="mb-4">
                <input type="text" wire:model.live="cari" placeholder="Cari user..." class="w-full md:w-1/3 rounded-lg border-gray-300">
            </div>

            <div class="overflow-x-auto border rounded-xl">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-800 text-white uppercase text-[10px] tracking-widest">
                        <tr>
                            <th class="p-4">Nama</th>
                            <th class="p-4">Email</th>
                            <th class="p-4 text-center">Peran</th>
                            <th class="p-4 text-center">Rekening Kas</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y bg-white">
                        @foreach($users as $u)
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 font-bold">{{ $u->name }}</td>
                            <td class="p-4">{{ $u->email }}</td>
                            <td class="p-4 text-center">
                                <span class="px-2 py-1 rounded-full text-[10px] font-black uppercase 
                                    {{ $u->peran == 'admin' ? 'bg-purple-100 text-purple-700' : '' }}
                                    {{ $u->peran == 'keuangan' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $u->peran == 'akademik' ? 'bg-blue-100 text-blue-700' : '' }}
                                    {{ $u->peran == 'mahasiswa' ? 'bg-gray-100 text-gray-700' : '' }}
                                    {{ $u->peran == 'superadmin' ? 'bg-red-100 text-red-700' : '' }}
                                    {{ $u->peran == 'kasir' ? 'bg-orange-100 text-orange-700' : '' }}
                                ">
                                    {{ $u->peran }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                @if($u->rekeningKas)
                                    <div class="font-bold text-slate-800">{{ $u->rekeningKas->kode }}</div>
                                    <div class="text-xs text-slate-600">{{ $u->rekeningKas->nama }}</div>
                                    <div class="mt-1 text-xs font-semibold {{ $u->rekeningKas->saldo < 0 ? 'text-red-600' : 'text-green-700' }}">
                                        Saldo: Rp {{ number_format($u->rekeningKas->saldo, 0, ',', '.') }}
                                    </div>
                                    <span class="mt-1 inline-block rounded px-2 py-0.5 text-[9px] font-bold uppercase {{ $u->rekeningKas->aktif ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $u->rekeningKas->aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">Tidak menggunakan rekening kas</span>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                @if($u->peran !== 'superadmin' || auth()->user()->peran === 'superadmin')
                                    <button wire:click="edit({{ $u->id }})" class="text-blue-600 font-bold underline text-xs uppercase">Edit</button>
                                @else
                                    <span class="text-xs text-slate-400">Khusus superadmin</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $users->links() }}</div>
        </div>
    </div>
</div>
