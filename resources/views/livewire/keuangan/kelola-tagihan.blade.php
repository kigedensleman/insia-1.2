<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-xl sm:rounded-lg">
            
            <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                <h2 class="text-xl font-bold text-gray-800">MAINTENANCE TAGIHAN MAHASISWA</h2>
                <div class="grid w-full grid-cols-1 gap-3 sm:grid-cols-2 md:w-2/3">
                    <div>
                        <label class="mb-1 block text-xs font-bold text-gray-600">Cari Mahasiswa</label>
                        <input type="text" wire:model.live="cari" placeholder="Cari Nama/NIM..." class="w-full rounded border-gray-300 shadow-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold text-gray-600">Kategori Biaya</label>
                        <select wire:model.live="kategori_filter" class="w-full rounded border-gray-300 shadow-sm">
                            <option value="">Semua Kategori</option>
                            @foreach($daftar_kategori as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Pesan Notifikasi -->
            @if(session()->has('pesan')) 
                <div class="bg-green-600 text-white p-3 mb-4 rounded-lg shadow font-bold italic">✅ {{ session('pesan') }}</div> 
            @endif
            @if(session()->has('error')) 
                <div class="bg-red-600 text-white p-3 mb-4 rounded-lg shadow font-bold">⚠️ {{ session('error') }}</div> 
            @endif

            @if($id_hapus)
                <div class="mb-8 rounded-xl border-2 border-red-200 bg-red-50 p-5 shadow-inner">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="font-black uppercase tracking-tight text-red-900">Arsipkan Tagihan</h3>
                            <p class="mt-1 text-sm text-red-800">Mahasiswa: <strong>{{ $info_mahasiswa }}</strong></p>
                            <p class="mt-2 text-xs leading-5 text-red-800">Tagihan hanya dapat diarsipkan jika tidak memiliki pembayaran aktif atau pengajuan yang menunggu proses. Riwayat pembayaran yang sudah dibatalkan tetap tersimpan; alasan dan jejak operator juga dicatat.</p>
                        </div>
                        <button type="button" wire:click="batalHapusTagihan" class="text-xs font-bold text-slate-600 hover:underline">BATAL</button>
                    </div>
                    <div class="mt-4">
                        <label for="alasan-penghapusan" class="mb-1 block text-xs font-bold uppercase text-red-800">Alasan penghapusan (wajib, minimal 8 karakter)</label>
                        <textarea id="alasan-penghapusan" wire:model="alasan_penghapusan" rows="3" maxlength="1000" class="w-full rounded-lg border-red-200 focus:border-red-500 focus:ring-red-500" placeholder="Contoh: tagihan ganda akibat kesalahan input; tagihan yang benar tetap dipertahankan."></textarea>
                        @error('alasan_penghapusan')<p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <button wire:click="hapusTagihan({{ $id_hapus }})" wire:confirm="Konfirmasi kedua: arsipkan tagihan ini dengan alasan yang sudah dicatat?" class="mt-3 w-full rounded-lg bg-red-700 px-5 py-3 text-sm font-black text-white hover:bg-red-800 sm:w-auto">ARSIPKAN TAGIHAN</button>
                </div>
            @endif

            <!-- Form Edit Potongan (DENGAN IDENTITAS MAHASISWA) -->
            @if($is_editing)
            <div class="mb-8 p-6 bg-indigo-50 border-2 border-indigo-200 rounded-xl shadow-inner animate-fade-in">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="font-black text-indigo-900 uppercase tracking-tight">Input Potongan / Beasiswa</h3>
                        <p class="text-sm text-indigo-700">Mahasiswa: <span class="font-bold underline">{{ $info_mahasiswa }}</span></p>
                    </div>
                    <button wire:click="batalEditPotongan" class="text-red-500 font-bold hover:underline text-xs">BATALKAN</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-bold text-indigo-600 uppercase mb-1">Nominal Potongan (Rp)</label>
                        <input type="number" wire:model="potongan" placeholder="Contoh: 500000" 
                               class="w-full rounded-lg border-indigo-300 focus:ring-indigo-500 focus:border-indigo-500 font-bold text-lg text-blue-700">
                        @error('potongan') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-indigo-600 uppercase mb-1">Alasan / Jenis Beasiswa</label>
                        <input type="text" wire:model="keterangan_potongan" placeholder="Contoh: Beasiswa Prestasi Semester 1" 
                               class="w-full rounded-lg border-indigo-300 focus:ring-indigo-500">
                        @error('keterangan_potongan') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <button wire:click="simpanPotongan" 
                            wire:confirm="Simpan perubahan potongan ini? Pastikan nominal dan alasan sudah benar."
                            class="w-full md:w-max bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-lg font-black text-sm shadow-md transition uppercase">
                        Update Potongan Tagihan
                    </button>
                </div>
            </div>
            @endif

            <!-- Tabel Data -->
            <div class="overflow-x-auto rounded-lg border border-gray-200">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-800 text-white uppercase text-[10px] tracking-widest">
                        <tr>
                            <th class="p-3 border">Mahasiswa</th>
                            <th class="p-3 border text-center">Jenis Pembayaran / Kategori</th>
                            <th class="p-3 border text-right">Tagihan Awal</th>
                            <th class="p-3 border text-right">Potongan</th>
                            <th class="p-3 border text-right">Harus Bayar</th>
                            <th class="p-3 border text-center">Status</th>
                            <th class="p-3 border text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($daftar_tagihan as $t)
                        <tr class="hover:bg-gray-50 transition {{ $id_tagihan == $t->id ? 'bg-yellow-50' : '' }}">
                            <td class="p-3 border">
                                <span class="font-bold text-gray-900 uppercase">{{ $t->mahasiswa?->nama_lengkap }}</span><br>
                                <small class="text-gray-500 font-mono">{{ $t->mahasiswa?->nim }}</small>
                            </td>
                            <td class="p-3 border text-center text-xs">
                                <span class="font-bold text-gray-900">{{ $t->kategori?->nama_kategori ?: '-' }}</span>
                                <span class="mt-1 block text-[9px] uppercase text-gray-500">
                                    {{ match ($t->kategori?->jenis_tagihan) {
                                        'per_semester' => 'Per Semester',
                                        'per_tahun' => 'Per Tahun',
                                        'fleksibel' => 'Fleksibel',
                                        'sekali' => 'Sekali Bayar',
                                        default => 'Global / Belum Ditentukan',
                                    } }}
                                </span>
                            </td>
                            <td class="p-3 border text-right text-gray-400 italic">
                                Rp {{ number_format($t->total_harus_bayar) }}
                            </td>
                            <td class="p-3 border text-right text-red-600 font-bold">
                                @if($t->potongan > 0) 
                                    -{{ number_format($t->potongan) }}
                                    <div class="text-[9px] font-normal italic text-gray-400">{{ $t->keterangan_potongan }}</div>
                                @else 
                                    - 
                                @endif
                            </td>
                            <td class="p-3 border text-right font-black text-blue-700 text-base">
                                Rp {{ number_format($t->sisa_nominal) }}
                            </td>
                            <td class="p-3 border text-center">
                                <span class="px-2 py-1 rounded-full text-[9px] font-black uppercase {{ $t->status == 'lunas' ? 'bg-green-100 text-green-700' : ($t->status == 'sebagian' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-700') }}">
                                    {{ $t->status }}
                                </span>
                            </td>
                            <td class="p-3 border text-center">
                                <div class="flex justify-center gap-2">
                                    @if($t->status === 'belum_bayar' && (float) ($t->total_dibayar ?? 0) <= 0 && !$t->bukti_pembayaran && (float) ($t->nominal_pengajuan ?? 0) <= 0 && $t->pembayaran->isEmpty())
                                        <button wire:click="editPotongan({{ $t->id }})" class="bg-yellow-400 hover:bg-yellow-500 text-yellow-900 p-1 px-3 rounded shadow-sm text-[10px] font-black transition">POTONGAN</button>
                                        <button wire:click="mulaiHapusTagihan({{ $t->id }})" class="bg-red-600 hover:bg-red-700 text-white p-1 px-3 rounded shadow-sm text-[10px] font-black transition">ARSIPKAN</button>
                                    @else
                                        <span class="rounded bg-slate-100 px-2 py-1 text-[9px] font-bold uppercase text-slate-500">Terkunci: pembayaran aktif/pengajuan</span>
                                    @endif
                                    @if(auth()->user()?->peran === 'superadmin')
                                        @if($t->status !== 'lunas' && !((float) ($t->total_dibayar ?? 0) > 0 && (float) ($t->sisa_nominal ?? 0) <= 0))
                                            <button type="button" wire:click="hapusPermanenTagihan({{ $t->id }})"
                                                wire:confirm="Hapus permanen tagihan #{{ $t->id }} milik {{ $t->mahasiswa?->nama_lengkap }}? Semua pembayaran, pengajuan pembatalan, bukti, dan catatan kas terkait akan ikut dihapus. Jika pembayaran satu transaksi mencakup tagihan lain, catatan transaksi itu ikut dihapus dan saldo tagihan lain dihitung ulang. Tindakan ini tidak dapat dibatalkan."
                                                class="bg-black hover:bg-gray-800 text-white p-1 px-3 rounded shadow-sm text-[10px] font-black transition">HAPUS TAGIHAN</button>
                                        @else
                                            <span class="rounded bg-slate-200 px-2 py-1 text-[9px] font-black uppercase text-slate-600">LUNAS · TIDAK DAPAT DIHAPUS</span>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="p-10 text-center italic text-gray-400">Data tagihan tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $daftar_tagihan->links() }}</div>
        </div>
    </div>
</div>
