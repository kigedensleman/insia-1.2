<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-xl sm:rounded-lg">
            @if (session()->has('pesan'))
                <div class="mb-4 rounded bg-green-100 p-3 font-bold text-green-700">{{ session('pesan') }}</div>
            @endif
            @if (session()->has('error'))
                <div class="mb-4 rounded bg-red-100 p-3 font-bold text-red-800">{{ session('error') }}</div>
            @endif
            <!-- Tambahkan di atas tabel, dekat tombol tambah -->
<div class="flex flex-col md:flex-row gap-4 mb-6 p-4 bg-indigo-50 border border-indigo-100 rounded-xl">
    
    <!-- Bagian Export -->
    <div class="flex-1">
        <h4 class="text-xs font-bold text-indigo-700 uppercase mb-2">Download Data</h4>
        <button wire:click="exportExcel" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-bold shadow hover:bg-indigo-700">
            Export ke Excel
        </button>
    </div>

<div class="flex-1 border-l-0 md:border-l md:pl-4 border-indigo-200">
    <div class="flex justify-between items-center mb-2">
        <h4 class="text-xs font-bold text-indigo-700 uppercase">Upload Data Baru (Import)</h4>
        
        <!-- Tombol Download Template -->
        <button wire:click="downloadTemplate" class="text-[10px] text-blue-600 font-bold hover:underline">
            📥 Download Template Excel
        </button>
    </div>

    <div class="flex gap-2">
        <input type="file" wire:model="file_excel" accept=".xlsx,.xls" class="text-xs border rounded p-1 bg-white">
        <button wire:click="importExcel" wire:loading.attr="disabled" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-bold shadow hover:bg-green-700 disabled:bg-gray-400">
            <span wire:loading.remove wire:target="importExcel">Upload</span>
            <span wire:loading wire:target="importExcel">Proses...</span>
        </button>
    </div>
    <div class="mt-1 text-xs text-gray-500">Format: .xlsx atau .xls, maksimal 40 MB.</div>
    @error('file_excel')
        <div class="mt-2 text-xs font-bold text-red-700 bg-red-100 border border-red-300 rounded p-2">
            File tidak dapat diproses: {{ $message }}
        </div>
    @enderror
</div>
</div>
            <div class="flex justify-end mb-6">
                <button wire:click="{{ $formTerbuka ? 'batal' : 'bukaForm' }}"
                        class="{{ $formTerbuka ? 'bg-gray-500 hover:bg-gray-600' : 'bg-blue-600 hover:bg-blue-700' }} text-white px-4 py-2 rounded-lg text-sm font-bold shadow">
                    {{ $formTerbuka ? 'Tutup Form' : '+ Tambah Mahasiswa' }}
                </button>
            </div>
            @if($formTerbuka)
            <div>
            <h2 class="text-xl font-bold mb-4 text-gray-800 border-b pb-2 uppercase">
                {{ $mahasiswa_id ? 'Edit Data Mahasiswa' : 'Tambah Mahasiswa Baru' }}
            </h2>

            
            @if (session()->has('pesan'))
                <div class="mb-4 text-green-700 font-bold p-3 bg-green-100 border-l-4 border-green-500 rounded shadow-sm">
                    {{ session('pesan') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="mb-4 text-red-800 font-bold p-3 bg-red-100 border-l-4 border-red-500 rounded shadow-sm whitespace-pre-line">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Form Input -->
            <div class="grid grid-cols-1 md:grid-cols-7 gap-4 mb-6 bg-gray-50 p-4 rounded-lg border">
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase">ID MHS</label>
                    <input type="text" value="{{ $id_mhs ?: 'Otomatis' }}" readonly
                           class="w-full rounded border-gray-300 bg-gray-200 text-gray-600">
                    <p class="text-[10px] text-gray-500 mt-1">Dibuat otomatis dan tidak dapat diubah.</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase">NIM <span class="font-normal">(opsional)</span></label>
                    <input type="text" wire:model="nim" placeholder="Boleh kosong" class="w-full rounded border-gray-300 focus:ring-blue-500">
                    @error('nim') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-600 uppercase">Nama Lengkap</label>
                    <input type="text" wire:model="nama_lengkap" class="w-full rounded border-gray-300 focus:ring-blue-500">
                    @error('nama_lengkap') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase">Program Studi</label>
                    <select wire:model="program_studi_id" class="w-full rounded border-gray-300 focus:ring-blue-500">
                        <option value="">-- Pilih Prodi --</option>
                        @foreach($daftar_prodi as $prodi)
                            <option value="{{ $prodi->id }}">{{ $prodi->nama_prodi }}</option>
                        @endforeach
                    </select>
                    @error('program_studi_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase">Angkatan</label>
                    <input type="number" wire:model="angkatan" placeholder="Contoh: 2024" class="w-full rounded border-gray-300">
                    @error('angkatan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase">Status</label>
                    <select wire:model="status" class="w-full rounded border-gray-300 text-xs">
                        <option value="aktif">Aktif</option>
                        <option value="non-aktif">Non-Aktif</option>
                        <option value="cuti">Cuti</option>
                        @if($status === 'mutasi')<option value="mutasi">Mutasi</option>@endif
                    </select>
                    @error('status') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>
            
            <div class="flex gap-2 mb-8">
                <button wire:click="simpan" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded shadow font-bold transition">
                    {{ $mahasiswa_id ? 'UPDATE DATA' : 'SIMPAN MAHASISWA' }}
                </button>
                @if($mahasiswa_id)
                    <button wire:click="batal" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded shadow font-bold transition">
                        BATAL
                    </button>
                @endif
            </div>

            <hr class="mb-6">
            </div>
            @endif

            @if($id_hapus_tunggakan)
                <div class="mb-8 rounded-xl border-2 border-red-300 bg-red-50 p-5 shadow-inner">
                    <h3 class="font-black uppercase text-red-900">Hapus Tunggakan Mahasiswa Mutasi</h3>
                    <p class="mt-1 text-sm text-red-900">Mahasiswa: <strong>{{ $info_mahasiswa }}</strong></p>
                    <p class="mt-2 text-xs text-slate-700">Sisa tagihan tidak lagi ditagih. Pembayaran yang sudah diterima, kuitansi, dan catatan kas tetap tersimpan.</p>
                    <label for="alasan-hapus-tunggakan" class="mb-1 mt-4 block text-xs font-bold uppercase text-red-900">Alasan (wajib, minimal 8 karakter)</label>
                    <textarea id="alasan-hapus-tunggakan" wire:model="alasan_hapus_tunggakan" rows="3" maxlength="1000" class="w-full rounded-lg border-red-200"></textarea>
                    @error('alasan_hapus_tunggakan')<p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>@enderror
                    <div class="mt-4 flex gap-2">
                        <button type="button" wire:click="prosesHapusTunggakan" wire:confirm="Hapus seluruh tunggakan mahasiswa ini?" wire:loading.attr="disabled" class="rounded bg-red-700 px-4 py-2 text-sm font-bold text-white hover:bg-red-800">HAPUS TUNGGAKAN</button>
                        <button type="button" wire:click="batalHapusTunggakan" class="rounded bg-gray-500 px-4 py-2 text-sm font-bold text-white hover:bg-gray-600">BATAL</button>
                    </div>
                </div>
            @endif

            @if($id_mutasi)
                <div class="mb-8 rounded-xl border-2 border-amber-300 bg-amber-50 p-5 shadow-inner">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="font-black uppercase text-amber-950">Mutasi Mahasiswa</h3>
                            <p class="mt-1 text-sm text-amber-900">Mahasiswa: <strong>{{ $info_mahasiswa }}</strong></p>
                            <p class="mt-2 text-sm text-amber-900">Ditemukan <strong>{{ $jumlah_tunggakan_mutasi }}</strong> tagihan tertunggak (belum bayar atau sebagian).</p>
                        </div>
                        <button type="button" wire:click="batalMutasi" class="text-xs font-bold text-slate-600 hover:underline">BATAL</button>
                    </div>
                    <div class="mt-4">
                        <label for="alasan-mutasi" class="mb-1 block text-xs font-bold uppercase text-amber-900">Alasan mutasi (wajib, minimal 8 karakter)</label>
                        <textarea id="alasan-mutasi" wire:model="alasan_mutasi" rows="3" maxlength="1000" class="w-full rounded-lg border-amber-200" placeholder="Jelaskan alasan mahasiswa dimutasi."></textarea>
                        @error('alasan_mutasi')<p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <fieldset class="mt-4 space-y-3">
                        <legend class="mb-2 text-xs font-bold uppercase text-amber-900">Perlakuan tagihan tertunggak</legend>
                        <label class="flex cursor-pointer gap-3 rounded-lg border border-amber-200 bg-white p-3">
                            <input type="radio" wire:model="opsi_tagihan_mutasi" value="pertahankan" class="mt-1">
                            <span><strong>TIDAK HAPUS — pertahankan seluruh tagihan</strong><span class="mt-1 block text-xs text-slate-600">Tagihan tetap tercatat dan terhubung dengan data mahasiswa setelah statusnya menjadi Mutasi.</span></span>
                        </label>
                        @if(auth()->user()->peran === 'superadmin')
                            <label class="flex cursor-pointer gap-3 rounded-lg border border-red-200 bg-white p-3">
                                <input type="radio" wire:model="opsi_tagihan_mutasi" value="hapus" class="mt-1">
                                <span><strong class="text-red-800">HAPUS SELURUH TAGIHAN TERTUNGGAK</strong><span class="mt-1 block text-xs text-slate-600">Sisa tagihan tidak lagi ditagih. Pembayaran yang sudah diterima, kuitansi, dan catatan kas tetap tersimpan.</span></span>
                            </label>
                        @else
                            <p class="rounded-lg border border-slate-200 bg-white p-3 text-xs text-slate-600">Penghapusan tunggakan hanya dapat dilakukan superadmin, bisa juga setelah mutasi selesai.</p>
                        @endif
                    </fieldset>
                    @error('opsi_tagihan_mutasi')<p class="mt-2 text-xs font-bold text-red-700">{{ $message }}</p>@enderror
                    <button type="button" wire:click="prosesMutasi" wire:confirm="Lanjutkan mutasi dengan pilihan perlakuan tagihan yang dipilih?"
                        class="mt-4 rounded-lg bg-amber-700 px-5 py-3 text-sm font-black text-white hover:bg-amber-800">PROSES MUTASI</button>
                </div>
            @endif

            <!-- Tabel -->
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-gray-700 uppercase tracking-wider">Daftar Mahasiswa</h3>
                <input type="text" wire:model.live="cari" placeholder="Cari Nama atau NIM..." class="w-1/3 rounded border-gray-300 shadow-sm">
            </div>
            
            <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-800 text-white uppercase text-xs">
                        <tr>
                            <th class="p-3 border">ID MHS</th>
                            <th class="p-3 border">NIM</th>
                            <th class="p-3 border">Nama Mahasiswa</th>
                            <th class="p-3 border text-center">Prodi</th>
                            <th class="p-3 border text-center">Angkatan</th>
                            <th class="p-3 border text-center">Status</th>
                            <th class="p-3 border text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($daftar_mahasiswa as $mhs)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-3 border font-mono text-gray-600">{{ $mhs->id_mhs }}</td>
                            <td class="p-3 border font-mono font-bold text-blue-700">{{ $mhs->nim ?: '-' }}</td>
                            <td class="p-3 border font-semibold text-gray-800">{{ $mhs->nama_lengkap }}</td>
                            <td class="p-3 border text-center text-gray-600">{{ $mhs->prodi->nama_prodi ?? '-' }}</td>
                            <td class="p-3 border text-center">{{ $mhs->angkatan }}</td>
                            <td class="p-3 border text-center">
                                <span class="px-2 py-1 rounded text-[10px] font-bold uppercase {{ $mhs->status == 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $mhs->status }}
                                </span>
                                @if($mhs->alasan_mutasi)
                                    <div class="mt-1 max-w-xs text-left text-[10px] text-gray-500" title="Alasan mutasi terakhir">Alasan: {{ $mhs->alasan_mutasi }}</div>
                                @endif
                            </td>
                            <td class="p-3 border text-center">
                                <div class="flex justify-center gap-2">
                                    <button wire:click="edit({{ $mhs->id_mhs }})" class="bg-yellow-400 hover:bg-yellow-500 text-yellow-900 px-3 py-1 rounded text-xs font-bold shadow-sm">
                                        EDIT
                                    </button>
                                    <button wire:click="hapus({{ $mhs->id_mhs }})" 
                                            wire:confirm="Yakin ingin menghapus data {{ $mhs->nama_lengkap }}?"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs font-bold shadow-sm">
                                        HAPUS
                                    </button>
                                    @if($mhs->status !== 'mutasi')
                                        <button wire:click="mulaiMutasi({{ $mhs->id_mhs }})" class="bg-amber-600 hover:bg-amber-700 text-white px-3 py-1 rounded text-xs font-bold shadow-sm">MUTASI</button>
                                    @else
                                        <button wire:click="kembalikanDariMutasi({{ $mhs->id_mhs }})"
                                            wire:confirm="Kembalikan {{ $mhs->nama_lengkap }} menjadi mahasiswa Aktif? Tagihan yang pernah dihapus tidak dipulihkan."
                                            class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-bold shadow-sm">KEMBALIKAN</button>
                                        @if($mhs->jumlah_tunggakan > 0 && auth()->user()->peran === 'superadmin')
                                            <button wire:click="mulaiHapusTunggakan({{ $mhs->id_mhs }})" class="bg-red-800 hover:bg-red-900 text-white px-3 py-1 rounded text-xs font-bold shadow-sm">HAPUS TUNGGAKAN</button>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="p-10 text-center text-gray-500 italic">Data mahasiswa tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $daftar_mahasiswa->links() }}</div>
        </div>
    </div>
</div>
