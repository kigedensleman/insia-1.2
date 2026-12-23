<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-8 shadow-xl sm:rounded-lg">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">LAPORAN PEMBAYARAN MAHASISWA</h2>

            <!-- CARDS STATISTIK -->
            <div class="grid grid-cols-1 md:grid-cols-9 gap-4 mb-8">
                <div class="md:col-span-1">
                    <label class="text-xs font-bold text-gray-500 uppercase italic">Kelompok Tunggakan</label>
                    <select wire:model.live="kelompok_periode" class="w-full rounded border-gray-300">
                        <option value="berjalan">Tunggakan Berjalan{{ $periode_aktif ? ' - ' . $periode_aktif->tahun_ajaran . ' ' . $periode_aktif->semester : '' }}</option>
                        <option value="terdahulu">Tunggakan Periode Lalu</option>
                        <option value="tertentu">Pilih Periode Tertentu</option>
                        <option value="semua">Semua Tunggakan</option>
                    </select>
                    @if($kelompok_periode === 'tertentu')
                        <select wire:model.live="periode_id" class="w-full rounded border-gray-300 mt-2">
                            <option value="">-- Pilih Periode Kampus --</option>
                            @foreach($daftar_periode as $p)
                                <option value="{{ $p->id }}">{{ $p->tahun_ajaran }} - {{ $p->semester }}</option>
                            @endforeach
                        </select>
                    @endif
                    <p class="mt-1 text-[10px] text-gray-500">
                        @if($kelompok_periode === 'berjalan')
                            Menampilkan periode aktif dan kewajiban global yang sedang berjalan.
                        @elseif($kelompok_periode === 'terdahulu')
                            Menampilkan tunggakan dari periode kampus sebelum periode aktif.
                        @elseif($kelompok_periode === 'tertentu')
                            Menampilkan tunggakan hanya pada satu periode kampus yang dipilih.
                        @else
                            Menampilkan seluruh tunggakan dari semua kelompok periode.
                        @endif
                    </p>
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase italic">Filter Angkatan</label>
                    <select wire:model.live="angkatan_filter" class="w-full rounded border-gray-300">
                        <option value="semua">Semua Angkatan</option>
                        @foreach($daftar_angkatan as $angkatan)
                            <option value="{{ $angkatan }}">Angkatan {{ $angkatan }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase italic">Filter Prodi</label>
                    <select wire:model.live="prodi_filter" class="w-full rounded border-gray-300">
                        <option value="semua">Semua Prodi</option>
                        @foreach($daftar_prodi as $prodi)
                            <option value="{{ $prodi->id }}">{{ $prodi->nama_prodi }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase italic">Kategori Biaya</label>
                    <select wire:model.live="kategori_filter" class="w-full rounded border-gray-300">
                        <option value="semua">Semua Kategori Biaya</option>
                        @foreach($daftar_kategori as $kategori)
                            <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="text-xs font-bold text-gray-500 uppercase italic">Rentang Tanggal Pembayaran</label>
                    <div class="flex gap-2">
                        <input type="date" wire:model.live="tanggal_mulai" aria-label="Tanggal mulai pembayaran" class="min-w-0 w-full rounded border-gray-300 text-sm">
                        <input type="date" wire:model.live="tanggal_selesai" aria-label="Tanggal akhir pembayaran" class="min-w-0 w-full rounded border-gray-300 text-sm">
                    </div>
                    <button type="button" wire:click="hapusFilterTanggal" class="mt-1 text-xs text-blue-600 hover:underline">Hapus filter tanggal</button>
                </div>
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                    <p class="text-xs font-bold text-blue-500 uppercase">Target Penagihan</p>
                    <p class="text-xl font-black">Rp {{ number_format($total_target) }}</p>
                </div>
                <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                    <p class="text-xs font-bold text-green-500 uppercase">{{ $tanggal_mulai || $tanggal_selesai ? 'Dibayar pada rentang ini' : 'Total Lunas' }}</p>
                    <p class="text-xl font-black text-green-700">Rp {{ number_format($total_lunas) }}</p>
                </div>
                <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                    <p class="text-xs font-bold text-red-500 uppercase">Sisa Tunggakan</p>
                    <p class="text-xl font-black text-red-700">Rp {{ number_format($total_tunggakan) }}</p>
                </div>
            </div>

            <div class="mb-6 rounded-lg border border-blue-200 bg-blue-50 p-3 text-xs text-blue-900">
                <strong>Catatan laporan:</strong> tagihan global seperti UKT 8 semester disimpan sebagai satu kewajiban.
                Kolom cakupan menunjukkan semester yang tercakup, sedangkan pembayaran dicatat sebagai cicilan terhadap total kewajiban tersebut.
            </div>

            <!-- TABS PEMISAH -->
            <div class="mb-6 flex flex-wrap gap-x-6 gap-y-3 border-b">
                <button wire:click="$set('status_filter', 'lunas')" class="pb-2 text-left text-sm font-bold {{ $status_filter == 'lunas' ? 'border-b-4 border-green-600 text-green-600' : 'text-gray-400' }}">DATA LUNAS</button>
                <button wire:click="$set('status_filter', 'tunggakan')" class="pb-2 text-left text-sm font-bold {{ $status_filter == 'tunggakan' ? 'border-b-4 border-red-600 text-red-600' : 'text-gray-400' }}">DATA TUNGGAKAN</button>
                <button wire:click="$set('status_filter', 'perorangan_lunas')" class="pb-2 text-left text-sm font-bold {{ $status_filter == 'perorangan_lunas' ? 'border-b-4 border-indigo-600 text-indigo-600' : 'text-gray-400' }}">TAGIHAN PERORANGAN LUNAS</button>
            </div>

            <!-- TABEL DETAIL -->
            @if($status_filter === 'perorangan_lunas')
                <div class="mb-4 rounded-lg border border-indigo-200 bg-indigo-50 p-3 text-xs text-indigo-900">
                    Tab ini menampilkan tagihan yang ditandai sebagai tagihan perorangan dan sudah lunas. Tagihan lama sebelum penanda sumber tersedia mungkin tidak tercakup.
                </div>
            @endif

                <!-- Tombol Cetak Semua (Hanya di Tab Tunggakan) -->
                @if($status_filter == 'tunggakan')
                <div class="mb-4 flex justify-end">
                    @if($kelompok_periode === 'tertentu' && $periode_id)
                        <a href="{{ route('keuangan.cetak-tunggakan', ['periode_id' => $periode_id, 'angkatan' => $angkatan_filter !== 'semua' ? $angkatan_filter : null]) }}" 
                           target="_blank" 
                           class="bg-red-700 text-white px-4 py-2 rounded-lg font-bold text-xs hover:bg-red-800 transition flex items-center shadow-lg">
                           <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                           CETAK SEMUA LEMBAR TUNGGAKAN
                        </a>
                    @else
                        <span class="text-xs text-gray-500 italic">Untuk mencetak surat, pilih “Periode Tertentu” terlebih dahulu.</span>
                    @endif
                </div>
                @endif

                <div class="mb-4">
                    <input type="text" wire:model.live="cari_nama" placeholder="Cari nama mahasiswa..." class="w-full rounded border-gray-300">
                </div>
                
                <table class="w-full border text-sm">
                    <thead class="{{ in_array($status_filter, ['lunas', 'perorangan_lunas'], true) ? 'bg-green-600' : 'bg-red-600' }} text-white font-bold">
                        <tr>
                            <th class="p-3 text-left">Mahasiswa</th>
                            <th class="p-3 text-left">Jenis Tagihan</th>
                            <th class="p-3 text-left">Cakupan Kewajiban</th>
                            <th class="p-3 text-right">Nominal</th>
                            <th class="p-3 text-left">Riwayat Pembayaran</th>
                            <th class="p-3 text-center">Status</th>
                            @if($status_filter == 'tunggakan')
                                <th class="p-3 text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data_tabel as $item)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">
                                <!-- Menggunakan ?-> agar tidak error jika mahasiswa null -->
                                <strong>{{ $item->mahasiswa?->nama_lengkap ?? 'Data Mahasiswa Hilang' }}</strong><br>
                                <small class="text-gray-500">{{ $item->mahasiswa?->nim ?? '-' }}</small>
                            </td>
                            <td class="p-3">{{ $item->kategori->nama_kategori ?? 'Tanpa Kategori' }}</td>
                            <td class="p-3 text-xs text-gray-600">{{ $item->cakupan_tagihan }}</td>
                            <td class="p-3 text-right font-bold">
    Rp {{ number_format($item->total_harus_bayar) }}
    <small class="block text-green-600">Dibayar{{ $tanggal_mulai || $tanggal_selesai ? ' pada rentang ini' : '' }}: Rp {{ number_format($item->pembayaran->sum('nominal')) }}</small>
    <small class="block text-red-600">Sisa: Rp {{ number_format($item->sisa_nominal) }}</small>
</td>
                            <td class="p-3 text-xs text-gray-600">
                                @if($item->pembayaran->isNotEmpty())
                                    <strong>{{ $item->pembayaran->count() }} kali pembayaran</strong><br>
                                    Terakhir: {{ optional($item->pembayaran->sortByDesc('tanggal_bayar')->first()->tanggal_bayar)->format('d/m/Y') ?? '-' }}
                                @else
                                    Belum ada pembayaran
                                @endif
                            </td>
                            <td class="p-3 text-center uppercase text-xs font-bold">
                                {{ str_replace('_', ' ', $item->status) }}
                            </td>
                            
                            @if($status_filter == 'tunggakan')
                            <td class="p-3 text-center">
                                <!-- Pastikan parameter route lengkap dan mahasiswa ada -->
                                @if($item->mahasiswa && $kelompok_periode === 'tertentu' && $periode_id)
                                    <a href="{{ route('keuangan.cetak-tunggakan', ['periode_id' => $periode_id, 'mahasiswa_id' => $item->mahasiswa->id_mhs, 'angkatan' => $angkatan_filter !== 'semua' ? $angkatan_filter : null]) }}" 
                                       target="_blank" 
                                       class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-[10px] font-bold border border-gray-300 hover:bg-gray-200 transition">
                                       CETAK SURAT
                                    </a>
                                @elseif($kelompok_periode !== 'tertentu')
                                    <span class="text-[10px] text-gray-400">Pilih periode tertentu</span>
                                @else
                                    -
                                @endif
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr><td colspan="{{ $status_filter == 'tunggakan' ? '7' : '6' }}" class="p-10 text-center italic text-gray-400">Data tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $data_tabel->links() }}</div>
        </div>
    </div>
</div>
