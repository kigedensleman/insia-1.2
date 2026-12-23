<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 rounded-2xl bg-gradient-to-r from-indigo-700 to-blue-600 p-6 text-white shadow-lg">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-100">Keuangan</p>
        <h1 class="mt-1 text-2xl font-black">Rekening Kas Admin</h1>
        <p class="mt-2 text-sm text-indigo-100">Pantau saldo setiap petugas dan lakukan pemindahbukuan antar rekening.</p>
    </div>

    @if(session()->has('pesan'))
        <div class="mb-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('pesan') }}</div>
    @endif

    @if(session()->has('error'))
        <div class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm font-bold text-red-700">{{ session('error') }}</div>
    @endif

    <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach($rekening as $item)
            @php($saldo = $item->saldo)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-black uppercase tracking-wider text-slate-400">{{ $item->kode }}</p>
                        <h2 class="mt-1 font-black text-slate-800">{{ $item->nama }}</h2>
                        <p class="mt-1 text-xs text-slate-500">{{ $item->user?->peran }} · {{ $item->user?->name }}</p>
                    </div>
                    <span class="rounded-full bg-emerald-50 px-2 py-1 text-[10px] font-black uppercase text-emerald-700">Aktif</span>
                </div>
                <p class="mt-5 text-xs font-bold uppercase text-slate-500">Saldo Tersedia</p>
                <p class="mt-1 text-2xl font-black {{ $item->saldo_tersedia < 0 ? 'text-red-600' : 'text-indigo-700' }}">Rp {{ number_format($item->saldo_tersedia, 0, ',', '.') }}</p>
                <div class="mt-2 flex justify-between text-xs text-slate-500"><span>Saldo aktual</span><strong>Rp {{ number_format($saldo, 0, ',', '.') }}</strong></div>
                @if($item->saldo_menunggu_keluar > 0)
                    <div class="mt-1 flex justify-between text-xs text-amber-700"><span>Menunggu persetujuan</span><strong>Rp {{ number_format($item->saldo_menunggu_keluar, 0, ',', '.') }}</strong></div>
                @endif
            </div>
        @endforeach
    </div>

    @if(in_array(auth()->user()->peran, ['superadmin', 'admin', 'keuangan', 'kasir'], true))
        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 text-lg font-black text-slate-800">Pemindahbukuan Antar Rekening</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Rekening Asal</label>
                    @if(auth()->user()->peran === 'superadmin')
                        <select wire:model="rekening_asal_id" class="w-full rounded-xl border-slate-300"><option value="">Pilih rekening</option>@foreach($rekening as $item)<option value="{{ $item->id }}">{{ $item->kode }} - {{ $item->nama }}</option>@endforeach</select>
                        @error('rekening_asal_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    @else
                        <input type="text" value="{{ $rekeningSendiri?->kode }} - {{ $rekeningSendiri?->nama }}" readonly class="w-full rounded-xl border-slate-300 bg-slate-100 text-slate-600">
                        <p class="mt-1 text-[10px] text-slate-500">Rekening asal otomatis memakai rekening kas milik Anda.</p>
                    @endif
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Rekening Tujuan</label>
                    <select wire:model="rekening_tujuan_id" class="w-full rounded-xl border-slate-300"><option value="">Pilih rekening</option>@foreach($rekening as $item)<option value="{{ $item->id }}">{{ $item->kode }} - {{ $item->nama }}</option>@endforeach</select>
                    @error('rekening_tujuan_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Tanggal</label>
                    <input type="date" wire:model="tanggal" class="w-full rounded-xl border-slate-300">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Nominal</label>
                    <input type="number" min="1" wire:model="nominal" class="w-full rounded-xl border-slate-300" placeholder="0">
                    @error('nominal')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2 xl:col-span-3">
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Keterangan</label>
                    <input type="text" wire:model="keterangan" class="w-full rounded-xl border-slate-300" placeholder="Contoh: Penyesuaian kas akhir shift">
                </div>
                <div class="flex items-end">
                    <button wire:click="ajukanPemindahbukuan" wire:confirm="Kirim permintaan pemindahbukuan? Nilai baru berpindah setelah penerima menyetujui." class="min-h-11 w-full rounded-xl bg-indigo-700 px-4 py-2 text-sm font-black text-white hover:bg-indigo-800">Kirim Permintaan</button>
                </div>
            </div>
        </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4"><h2 class="font-black text-slate-800">Riwayat Pemindahbukuan</h2></div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[10px] font-black uppercase text-slate-500"><tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Asal</th><th class="px-4 py-3">Tujuan</th><th class="px-4 py-3 text-right">Nominal</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Diproses Oleh</th></tr></thead>
                <tbody class="divide-y">
                    @forelse($pemindahbukuan as $item)
                        <tr><td class="px-4 py-3">{{ $item->tanggal->format('d/m/Y') }}</td><td class="px-4 py-3 font-bold">{{ $item->rekeningAsal?->kode }}</td><td class="px-4 py-3 font-bold">{{ $item->rekeningTujuan?->kode }}</td><td class="px-4 py-3 text-right font-black">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td><td class="px-4 py-3">{{ $item->status }}</td><td class="px-4 py-3">{{ $item->pencatat?->name }}</td></tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada pemindahbukuan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $pemindahbukuan->links() }}</div>
    </div>

    @if($permintaanMasuk->isNotEmpty())
        <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 p-5">
            <h2 class="mb-3 font-black text-amber-900">Permintaan Masuk Menunggu Persetujuan Anda</h2>
            <div class="space-y-3">
                @foreach($permintaanMasuk as $item)
                    <div class="rounded-xl border border-amber-200 bg-white p-4">
                        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                            <div><p class="text-xs font-bold uppercase text-slate-400">Dari {{ $item->rekeningAsal?->nama }} · {{ $item->tanggal->format('d/m/Y') }}</p><p class="mt-1 text-lg font-black text-slate-800">Rp {{ number_format($item->nominal, 0, ',', '.') }}</p><p class="text-xs text-slate-500">{{ $item->keterangan }}</p></div>
                            <div class="flex gap-2"><input type="text" wire:model="catatan_persetujuan" class="min-w-48 rounded-xl border-slate-300 text-xs" placeholder="Catatan (opsional)"><button wire:click="setujui({{ $item->id }})" wire:confirm="Setujui pemindahbukuan dan pindahkan nilai sekarang?" class="rounded-xl bg-emerald-700 px-4 py-2 text-xs font-black text-white">Setujui</button><button wire:click="tolak({{ $item->id }})" wire:confirm="Tolak permintaan pemindahbukuan ini?" class="rounded-xl bg-red-600 px-4 py-2 text-xs font-black text-white">Tolak</button></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if($permintaanSaya->isNotEmpty())
        <div class="mb-6 rounded-2xl border border-blue-200 bg-blue-50 p-5">
            <h2 class="mb-3 font-black text-blue-900">Permintaan Kirim yang Belum Diputuskan Penerima</h2>
            <div class="space-y-2">
                @foreach($permintaanSaya as $item)
                    <div class="flex flex-col gap-2 rounded-xl border border-blue-200 bg-white p-3 text-sm md:flex-row md:items-center md:justify-between"><p><strong>Rp {{ number_format($item->nominal, 0, ',', '.') }}</strong> ke {{ $item->rekeningTujuan?->nama }} · {{ $item->tanggal->format('d/m/Y') }}</p><button wire:click="batalkan({{ $item->id }})" wire:confirm="Batalkan permintaan pemindahbukuan ini?" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-600">Batalkan</button></div>
                @endforeach
            </div>
        </div>
    @endif
</div>
