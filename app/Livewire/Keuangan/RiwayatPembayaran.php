<?php

namespace App\Livewire\Keuangan;

use App\Models\PembayaranTagihan;
use App\Services\PembatalanPembayaranService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class RiwayatPembayaran extends Component
{
    use WithPagination;

    public string $cari = '';
    public string $status_filter = 'semua';
    public ?int $id_pembatalan = null;
    public string $alasan_pembatalan = '';

    public function updatedCari(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function mulaiAjukanPembatalan(int $pembayaranId): void
    {
        abort_unless(in_array(auth()->user()?->peran, ['kasir', 'admin', 'keuangan'], true), 403);
        $pembayaran = PembayaranTagihan::findOrFail($pembayaranId);
        if ($pembayaran->status !== 'tercatat') {
            return;
        }

        $this->id_pembatalan = $pembayaranId;
        $this->alasan_pembatalan = '';
    }

    public function batalAjukanPembatalan(): void
    {
        $this->id_pembatalan = null;
        $this->alasan_pembatalan = '';
        $this->resetErrorBag('alasan_pembatalan');
    }

    public function ajukanPembatalan(int $pembayaranId): void
    {
        abort_unless(in_array(auth()->user()?->peran, ['kasir', 'admin', 'keuangan'], true), 403);
        $this->validate(['alasan_pembatalan' => 'required|string|min:8|max:1000']);

        try {
            app(PembatalanPembayaranService::class)->ajukan(
                $pembayaranId,
                (int) auth()->id(),
                $this->alasan_pembatalan
            );
        } catch (\RuntimeException $exception) {
            $this->addError('alasan_pembatalan', $exception->getMessage());
            return;
        }

        $this->batalAjukanPembatalan();
        session()->flash('pesan', 'Permintaan pembatalan dikirim untuk persetujuan admin/keuangan.');
    }

    public function batalkanLangsungOlehAdmin(int $pembayaranId): void
    {
        abort_unless(auth()->user()?->peran === 'admin', 403);
        $this->validate(['alasan_pembatalan' => 'required|string|min:8|max:1000']);

        try {
            app(PembatalanPembayaranService::class)->batalkanLangsungOlehAdmin(
                $pembayaranId,
                (int) auth()->id(),
                $this->alasan_pembatalan
            );
        } catch (\RuntimeException $exception) {
            $this->addError('alasan_pembatalan', $exception->getMessage());
            return;
        }

        $this->batalAjukanPembatalan();
        session()->flash('pesan', 'Admin membatalkan transaksi langsung. Alasan dan proses pembalik tersimpan di audit.');
    }

    private function queryKelompokTransaksi(): Builder
    {
        return PembayaranTagihan::query()
            ->when($this->status_filter !== 'semua', fn ($query) => $query->where('status', $this->status_filter))
            ->when(trim($this->cari) !== '', function ($query) {
                $search = trim($this->cari);
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->whereHas('tagihan.mahasiswa', fn ($mhs) => $mhs
                        ->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%")
                    )
                        ->orWhereHas('tagihan.kategori', fn ($kategori) => $kategori->where('nama_kategori', 'like', "%{$search}%"))
                        ->orWhere('keterangan', 'like', "%{$search}%")
                        ->orWhere('transaction_group_id', 'like', "%{$search}%");

                    if (is_numeric($search)) {
                        $subQuery->orWhere('pembayaran_tagihan.id', (int) $search);
                    }
                });
            });
    }

    public function render()
    {
        $keyExpression = "COALESCE(transaction_group_id, CONCAT('single-', id))";
        $kelompokPage = $this->queryKelompokTransaksi()
            ->select([])
            ->selectRaw("{$keyExpression} as transaction_key, MAX(id) as latest_id")
            ->groupByRaw($keyExpression)
            ->orderByDesc('latest_id')
            ->paginate(15);

        $keys = collect($kelompokPage->items())->pluck('transaction_key');
        $groupIds = $keys->reject(fn ($key) => Str::startsWith($key, 'single-'))->values();
        $paymentIds = $keys->filter(fn ($key) => Str::startsWith($key, 'single-'))
            ->map(fn ($key) => (int) Str::after($key, 'single-'))
            ->values();

        $pembayaran = collect();
        if ($groupIds->isNotEmpty() || $paymentIds->isNotEmpty()) {
            $pembayaran = PembayaranTagihan::with([
                'tagihan.mahasiswa.prodi',
                'tagihan.kategori',
                'permintaanPembatalan.pengaju',
                'permintaanPembatalan.pemutus',
                'pencatat',
            ])->where(function ($query) use ($groupIds, $paymentIds) {
                if ($groupIds->isNotEmpty()) {
                    $query->whereIn('transaction_group_id', $groupIds);
                }
                if ($paymentIds->isNotEmpty()) {
                    $method = $groupIds->isNotEmpty() ? 'orWhereIn' : 'whereIn';
                    $query->{$method}('id', $paymentIds);
                }
            })->orderBy('id')->get()->groupBy(fn ($item) => $item->transaction_group_id ?: 'single-' . $item->id);
        }

        $transaksi = collect($kelompokPage->items())->map(function ($group) use ($pembayaran) {
            $items = $pembayaran->get($group->transaction_key, collect());
            $first = $items->first();

            return [
                'key' => $group->transaction_key,
                'latest_id' => (int) $group->latest_id,
                'pembayaran' => $items,
                'nominal' => $items->sum('nominal'),
                'status' => $first?->status,
                'nama_mahasiswa' => $first?->tagihan?->mahasiswa?->nama_lengkap ?? 'Data mahasiswa tidak tersedia',
                'nim' => $first?->tagihan?->mahasiswa?->nim,
                'tanggal_bayar' => $items->max('tanggal_bayar'),
                'pencatat' => $first?->pencatat?->name,
                'permintaan' => $first?->permintaanPembatalan,
            ];
        });

        return view('livewire.keuangan.riwayat-pembayaran', compact('transaksi', 'kelompokPage'))
            ->layout('layouts.kasir');
    }
}
