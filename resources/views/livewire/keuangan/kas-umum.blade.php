<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <!-- Tambahkan di baris paling atas di dalam div container -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-gradient-to-r from-green-500 to-green-600 p-6 rounded-xl text-white shadow-lg">
        <p class="text-xs font-bold uppercase opacity-80">Total Pemasukan (Sesuai Filter)</p>
        <p class="text-3xl font-black mt-1">Rp {{ number_format($total_masuk) }}</p>
    </div>
    <div class="bg-gradient-to-r from-red-500 to-red-600 p-6 rounded-xl text-white shadow-lg">
        <p class="text-xs font-bold uppercase opacity-80">Total Pengeluaran (Sesuai Filter)</p>
        <p class="text-3xl font-black mt-1">Rp {{ number_format($total_keluar) }}</p>
    </div>
    <div class="bg-gradient-to-r from-blue-700 to-blue-800 p-6 rounded-xl text-white shadow-lg border-b-8 border-yellow-400">
        <p class="text-xs font-bold uppercase opacity-80">Saldo Bersih (Sesuai Filter)</p>
        <p class="text-3xl font-black mt-1">Rp {{ number_format($total_masuk - $total_keluar) }}</p>
    </div>
</div>
        @if(session()->has('pesan')) <div class="rounded bg-green-50 p-3 font-semibold text-green-700">{{ session('pesan') }}</div> @endif
        @if(session()->has('error')) <div class="rounded bg-red-50 p-3 font-semibold text-red-700">{{ session('error') }}</div> @endif
        <!-- Form Input -->
        <div class="bg-white p-6 shadow sm:rounded-lg">
            <h2 class="font-bold text-lg mb-4 text-gray-800">Input Kas Umum</h2>
            <div class="mb-5 grid grid-cols-1 md:grid-cols-2 gap-3">
                <button type="button" wire:click="setJenis('masuk')"
                        class="p-4 rounded-lg border-2 text-left {{ $jenis === 'masuk' ? 'border-green-600 bg-green-50 text-green-800' : 'border-gray-200 text-gray-500' }}">
                    <span class="block text-xs font-black uppercase">＋ Input Pemasukan</span>
                    <span class="text-[11px]">Dana masuk ke kas kampus</span>
                </button>
                <button type="button" wire:click="setJenis('keluar')"
                        class="p-4 rounded-lg border-2 text-left {{ $jenis === 'keluar' ? 'border-red-600 bg-red-50 text-red-800' : 'border-gray-200 text-gray-500' }}">
                    <span class="block text-xs font-black uppercase">－ Input Pengeluaran</span>
                    <span class="text-[11px]">Dana keluar dari kas kampus</span>
                </button>
            </div>
            @if($form_terbuka)
            <div class="mb-3 flex items-center justify-between rounded-lg bg-gray-50 px-3 py-2">
                <span class="text-xs font-bold {{ $jenis === 'masuk' ? 'text-green-700' : 'text-red-700' }}">
                    FORM {{ $jenis === 'masuk' ? 'PEMASUKAN' : 'PENGELUARAN' }}
                </span>
                <button type="button" wire:click="tutupForm" class="text-xs font-bold text-gray-500 hover:text-gray-800">Tutup Form</button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                <div>
                    <label class="text-xs font-bold text-gray-600">Tgl Transaksi</label>
                    <input type="date" wire:model="tanggal" class="w-full rounded border-gray-300">
                </div>
                <div class="md:col-span-2">
                    <label class="text-xs font-bold text-gray-600">Keterangan</label>
                    <input type="text" wire:model="keterangan" placeholder="Contoh: Bayar langganan Internet Wifi" class="w-full rounded border-gray-300">
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-600">Kategori {{ $jenis === 'masuk' ? 'Pemasukan' : 'Pengeluaran' }}</label>
<select wire:model="kategori_kas_id" class="w-full rounded border-gray-300">
    <option value="">-- Pilih Kategori {{ $jenis === 'masuk' ? 'Pemasukan' : 'Pengeluaran' }} --</option>
    @foreach($pilihan_kategori as $pk)
        <option value="{{ $pk->id }}">{{ $pk->nama_kategori }}</option>
    @endforeach
</select>
@error('kategori_kas_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-600">Nominal {{ $jenis === 'masuk' ? 'Pemasukan' : 'Pengeluaran' }} (Rp)</label>
                    <input type="number" wire:model="nominal" class="w-full rounded border-gray-300">
                </div>
                <div class="md:col-span-1">
                    <button wire:click="simpan" class="w-full bg-blue-600 text-white font-bold py-2 rounded shadow">SIMPAN</button>
                </div>
            </div>
            @if(session()->has('pesan')) <div class="mt-4 text-green-600 font-bold italic">{{ session('pesan') }}</div> @endif
            @if(session()->has('error')) <div class="mt-4 text-red-600 font-bold italic">{{ session('error') }}</div> @endif
            @endif
        </div>

        <!-- Tabel Riwayat -->
        <div class="bg-white p-6 shadow sm:rounded-lg">
            <div class="flex justify-between mb-4">
                <div class="flex gap-4">
                    <div class="bg-green-100 p-2 px-4 rounded border border-green-200">
                        <span class="text-xs text-green-600 font-bold uppercase">Total Pemasukan</span>
                        <p class="text-xl font-bold text-green-800">Rp {{ number_format($total_masuk) }}</p>
                    </div>
                    <div class="bg-red-100 p-2 px-4 rounded border border-red-200">
                        <span class="text-xs text-red-600 font-bold uppercase">Total Pengeluaran</span>
                        <p class="text-xl font-bold text-red-800">Rp {{ number_format($total_keluar) }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2 items-center">
                    <input type="text" wire:model.live="cari" placeholder="Cari keterangan/kategori..." class="rounded border-gray-300 h-10">
                    <select wire:model.live="filter_jenis" class="rounded border-gray-300 h-10 text-sm">
                        <option value="semua">Semua Jenis</option>
                        <option value="masuk">Pemasukan</option>
                        <option value="keluar">Pengeluaran</option>
                    </select>
                    <select wire:model.live="filter_sumber" class="rounded border-gray-300 h-10 text-sm">
                        <option value="semua">Semua Sumber</option>
                        <option value="manual">Manual Kas Umum</option>
                        <option value="pembayaran_mahasiswa">Pembayaran Mahasiswa</option>
                    </select>
                </div>
            </div>

            <table class="w-full border text-sm">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="p-3 border">Tanggal</th>
                        <th class="p-3 border">Keterangan</th>
                        <th class="p-3 border">Kategori</th>
                        <th class="p-3 border">Sumber Transaksi</th>
                        <th class="p-3 border text-right">Masuk (Rp)</th>
                        <th class="p-3 border text-right">Keluar (Rp)</th>
                        <th class="p-3 border text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftar_kas as $k)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3 border text-center">{{ date('d/m/Y', strtotime($k->tanggal)) }}</td>
                        <td class="p-3 border">
                            {{ $k->keterangan }}
                            @if($k->status === 'dikoreksi')<span class="ml-1 inline-block rounded bg-red-100 px-2 py-1 text-[9px] font-black uppercase text-red-700">Dikoreksi · tidak dihitung ke saldo</span>
                            @elseif($k->permintaan_pembatalan_id && $k->permintaanPembatalan?->jenis_penyelesaian === 'koreksi_alokasi')<span class="ml-1 inline-block rounded bg-indigo-100 px-2 py-1 text-[9px] font-black uppercase text-indigo-700">Koreksi alokasi</span>@endif
                            @if($k->permintaan_pembatalan_id && !$k->permintaanPembatalan?->jenis_penyelesaian && $k->jenis === 'keluar')<span class="ml-1 inline-block rounded bg-amber-100 px-2 py-1 text-[9px] font-black uppercase text-amber-800">Pembatalan lama · perlu verifikasi</span>@endif
                        </td>
                        <td class="p-3 border text-center"><span class="bg-gray-200 px-2 py-1 rounded text-[10px]">{{ $k->kategori_relasi?->nama_kategori ?? $k->kategori ?? '-' }}</span></td>
                        <td class="p-3 border text-center">
                            <span class="px-2 py-1 rounded text-[10px] font-bold {{ $k->tagihan_mahasiswa_id ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700' }}">
                                {{ $k->sumber_transaksi }}
                            </span>
                        </td>
                        <td class="p-3 border text-right font-bold {{ $k->status === 'dikoreksi' ? 'text-gray-400 line-through' : 'text-green-600' }}">{{ $k->jenis == 'masuk' ? number_format($k->nominal) : '-' }}</td>
                        <td class="p-3 border text-right font-bold {{ $k->status === 'dikoreksi' ? 'text-gray-400 line-through' : 'text-red-600' }}">{{ $k->jenis == 'keluar' ? number_format($k->nominal) : '-' }}</td>

                        <td class="p-3 border text-center">
                            @if(auth()->user()?->peran === 'superadmin')
                                <div class="flex justify-center gap-3">
                                    <button type="button" wire:click="mulaiEdit({{ $k->id }})" class="text-blue-600 hover:text-blue-800 underline text-xs font-bold">Edit</button>
                                    <button type="button" wire:click="hapus({{ $k->id }})"
                                        wire:confirm="Hapus transaksi ini? Jika terkait pembayaran atau pembatalan/pengembalian mahasiswa, seluruh catatan dalam rangkaian tersebut akan dihapus dan saldo tagihan dihitung ulang."
                                        class="text-red-600 hover:text-red-800 underline text-xs font-bold">Hapus</button>
                                </div>
                            @else
                                <span class="text-gray-400 text-[10px]">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="p-8 text-center italic text-gray-400">Tidak ada transaksi sesuai filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $daftar_kas->links() }}</div>
        </div>
        @if($id_edit)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
                <div class="w-full max-w-2xl rounded-xl bg-white p-6 shadow-xl">
                    <h3 class="mb-4 text-lg font-bold">Edit Transaksi BKU</h3>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div><label class="text-xs font-bold">Tanggal</label><input type="date" wire:model="tanggal" class="w-full rounded border-gray-300">@error('tanggal')<span class="text-xs text-red-600">{{ $message }}</span>@enderror</div>
                        <div><label class="text-xs font-bold">Jenis</label><select wire:model.live="jenis" class="w-full rounded border-gray-300"><option value="masuk">Pemasukan</option><option value="keluar">Pengeluaran</option></select>@error('jenis')<span class="text-xs text-red-600">{{ $message }}</span>@enderror</div>
                        <div class="md:col-span-2"><label class="text-xs font-bold">Keterangan</label><input type="text" wire:model="keterangan" class="w-full rounded border-gray-300">@error('keterangan')<span class="text-xs text-red-600">{{ $message }}</span>@enderror</div>
                        <div><label class="text-xs font-bold">Nominal (Rp)</label><input type="number" min="1" wire:model="nominal" class="w-full rounded border-gray-300">@error('nominal')<span class="text-xs text-red-600">{{ $message }}</span>@enderror</div>
                        <div><label class="text-xs font-bold">Kategori</label><select wire:model="kategori_kas_id" class="w-full rounded border-gray-300"><option value="">-- Pilih kategori --</option>@foreach($pilihan_kategori as $pk)<option value="{{ $pk->id }}">{{ $pk->nama_kategori }}</option>@endforeach</select>@error('kategori_kas_id')<span class="text-xs text-red-600">{{ $message }}</span>@enderror</div>
                    </div>
                    <div class="mt-5 flex justify-end gap-2"><button type="button" wire:click="batalEdit" class="rounded border px-4 py-2">Batal</button><button type="button" wire:click="simpanEdit" class="rounded bg-blue-600 px-4 py-2 font-bold text-white">Simpan Perubahan</button></div>
                </div>
            </div>
        @endif
    </div>
</div>
