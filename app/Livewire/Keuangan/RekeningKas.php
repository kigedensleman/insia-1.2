<?php

namespace App\Livewire\Keuangan;

use App\Models\KategoriKas;
use App\Models\KasUmum;
use App\Models\Pemindahbukuan;
use App\Models\RekeningKas as RekeningKasModel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class RekeningKas extends Component
{
    public $rekening_asal_id;
    public $rekening_tujuan_id;
    public $tanggal;
    public $nominal;
    public $keterangan;
    public $catatan_persetujuan;

    public function mount(): void
    {
        $this->tanggal = now()->toDateString();
        RekeningKasModel::pastikanUntukUser(auth()->user());
    }

    public function ajukanPemindahbukuan(): void
    {
        $this->validate([
            'rekening_tujuan_id' => 'required|exists:rekening_kas,id|different:rekening_asal_id',
            'tanggal' => 'required|date',
            'nominal' => 'required|numeric|min:1',
            'keterangan' => 'nullable|max:255',
        ], [
            'rekening_tujuan_id.different' => 'Rekening tujuan harus berbeda dari rekening asal.',
        ]);

        $user = auth()->user();
        $rekeningSendiri = RekeningKasModel::pastikanUntukUser($user);

        try {
            DB::transaction(function () use ($user, $rekeningSendiri) {
                if ($user->peran === 'superadmin') {
                    $this->validate(['rekening_asal_id' => 'required|exists:rekening_kas,id']);
                    $asal = RekeningKasModel::whereKey($this->rekening_asal_id)->where('aktif', true)->lockForUpdate()->firstOrFail();
                } else {
                    if (!$rekeningSendiri) {
                        throw new \RuntimeException('Anda tidak memiliki rekening kas untuk mengirim nilai.');
                    }
                    $asal = RekeningKasModel::whereKey($rekeningSendiri->id)->where('aktif', true)->lockForUpdate()->firstOrFail();
                }

                $tujuan = RekeningKasModel::whereKey($this->rekening_tujuan_id)->where('aktif', true)->lockForUpdate()->firstOrFail();
                if ($asal->id === $tujuan->id) {
                    throw new \RuntimeException('Rekening tujuan harus berbeda dari rekening asal.');
                }

                $nominal = (float) $this->nominal;
                $saldoTersedia = (float) $asal->saldoTersedia;
                if ($nominal > $saldoTersedia) {
                    throw new \RuntimeException('Saldo tersedia tidak mencukupi. Saldo tersedia: Rp ' . number_format($saldoTersedia, 0, ',', '.'));
                }

                Pemindahbukuan::create([
                    'rekening_asal_id' => $asal->id,
                    'rekening_tujuan_id' => $tujuan->id,
                    'nominal' => $nominal,
                    'tanggal' => $this->tanggal,
                    'keterangan' => $this->keterangan ?: "Permintaan pemindahbukuan {$asal->kode} ke {$tujuan->kode}",
                    'dicatat_oleh' => $user->id,
                    'status' => 'menunggu',
                ]);
            });
        } catch (\RuntimeException $exception) {
            $this->addError('nominal', $exception->getMessage());
            return;
        }

        session()->flash('pesan', 'Permintaan pemindahbukuan dikirim. Nilai akan berpindah setelah penerima menyetujui.');
        $this->reset(['rekening_asal_id', 'rekening_tujuan_id', 'nominal', 'keterangan']);
    }

    public function setujui(int $id): void
    {
        $user = auth()->user();

        try {
            DB::transaction(function () use ($id, $user) {
                $transfer = Pemindahbukuan::whereKey($id)->where('status', 'menunggu')->lockForUpdate()->firstOrFail();
                $tujuan = RekeningKasModel::whereKey($transfer->rekening_tujuan_id)->where('aktif', true)->lockForUpdate()->firstOrFail();

                if ($tujuan->user_id !== $user->id) {
                    throw new \RuntimeException('Hanya pemilik rekening penerima yang dapat menyetujui pemindahbukuan ini.');
                }

                $asal = RekeningKasModel::whereKey($transfer->rekening_asal_id)->lockForUpdate()->firstOrFail();
                $saldoAktual = (float) $asal->saldo;
                $reservasi = (float) $asal->pemindahbukuanKeluar()->where('status', 'menunggu')->where('id', '!=', $transfer->id)->sum('nominal');
                if ((float) $transfer->nominal > $saldoAktual - $reservasi) {
                    throw new \RuntimeException('Saldo rekening asal sudah tidak mencukupi untuk menyetujui transfer ini.');
                }

                $kategoriKeluar = KategoriKas::firstOrCreate(['nama_kategori' => 'Pemindahbukuan Antar Rekening'], ['jenis' => 'keluar']);
                $kategoriMasuk = KategoriKas::firstOrCreate(['nama_kategori' => 'Pemindahbukuan Antar Rekening'], ['jenis' => 'masuk']);

                KasUmum::create([
                    'tanggal' => $transfer->tanggal,
                    'jenis' => 'keluar',
                    'keterangan' => ($transfer->keterangan ?: 'Pemindahbukuan') . " - ke {$tujuan->nama}",
                    'nominal' => $transfer->nominal,
                    'kategori' => 'Pemindahbukuan Antar Rekening',
                    'kategori_kas_id' => $kategoriKeluar->id,
                    'rekening_kas_id' => $asal->id,
                    'dicatat_oleh' => $user->id,
                ]);

                KasUmum::create([
                    'tanggal' => $transfer->tanggal,
                    'jenis' => 'masuk',
                    'keterangan' => ($transfer->keterangan ?: 'Pemindahbukuan') . " - dari {$asal->nama}",
                    'nominal' => $transfer->nominal,
                    'kategori' => 'Pemindahbukuan Antar Rekening',
                    'kategori_kas_id' => $kategoriMasuk->id,
                    'rekening_kas_id' => $tujuan->id,
                    'dicatat_oleh' => $user->id,
                ]);

                $transfer->update([
                    'status' => 'disetujui',
                    'disetujui_pada' => now(),
                    'disetujui_oleh' => $user->id,
                    'catatan_persetujuan' => $this->catatan_persetujuan ?: null,
                ]);
            });
        } catch (\RuntimeException $exception) {
            session()->flash('error', $exception->getMessage());
            return;
        }

        $this->catatan_persetujuan = null;
        session()->flash('pesan', 'Pemindahbukuan disetujui dan nilai telah berpindah.');
    }

    public function tolak(int $id): void
    {
        $user = auth()->user();
        $transfer = Pemindahbukuan::whereKey($id)->where('status', 'menunggu')->firstOrFail();

        if ((int) $transfer->rekeningTujuan?->user_id !== (int) $user->id) {
            session()->flash('error', 'Hanya pemilik rekening penerima yang dapat menolak pemindahbukuan ini.');
            return;
        }

        $transfer->update([
            'status' => 'ditolak',
            'ditolak_pada' => now(),
            'ditolak_oleh' => $user->id,
            'catatan_persetujuan' => $this->catatan_persetujuan ?: null,
        ]);

        $this->catatan_persetujuan = null;
        session()->flash('pesan', 'Permintaan pemindahbukuan ditolak.');
    }

    public function batalkan(int $id): void
    {
        $user = auth()->user();
        $transfer = Pemindahbukuan::whereKey($id)->where('status', 'menunggu')->firstOrFail();

        if ($user->peran !== 'superadmin' && (int) $transfer->dicatat_oleh !== (int) $user->id) {
            session()->flash('error', 'Hanya pengirim atau superadmin yang dapat membatalkan permintaan ini.');
            return;
        }

        $transfer->update([
            'status' => 'dibatalkan',
            'catatan_persetujuan' => 'Dibatalkan oleh pengirim.',
        ]);
        session()->flash('pesan', 'Permintaan pemindahbukuan dibatalkan.');
    }

    public function render()
    {
        $user = auth()->user();
        $rekeningSendiri = RekeningKasModel::pastikanUntukUser($user);
        $rekening = RekeningKasModel::with('user')->where('aktif', true)->orderBy('kode')->get();

        $riwayatQuery = Pemindahbukuan::with([
            'rekeningAsal.user', 'rekeningTujuan.user', 'pencatat', 'penyetuju', 'penolak',
        ]);

        if ($user->peran !== 'superadmin') {
            $rekeningId = $rekeningSendiri?->id;
            $riwayatQuery->where(function ($query) use ($rekeningId) {
                $query->where('rekening_asal_id', $rekeningId)
                    ->orWhere('rekening_tujuan_id', $rekeningId);
            });
        }

        $permintaanMasuk = $rekeningSendiri
            ? Pemindahbukuan::with(['rekeningAsal.user', 'pencatat'])->where('rekening_tujuan_id', $rekeningSendiri->id)->where('status', 'menunggu')->latest('tanggal')->latest('id')->get()
            : collect();

        $permintaanSaya = $rekeningSendiri
            ? Pemindahbukuan::with(['rekeningTujuan.user'])->where('rekening_asal_id', $rekeningSendiri->id)->where('status', 'menunggu')->latest('tanggal')->latest('id')->get()
            : collect();

        return view('livewire.keuangan.rekening-kas', [
            'rekening' => $rekening,
            'rekeningSendiri' => $rekeningSendiri,
            'permintaanMasuk' => $permintaanMasuk,
            'permintaanSaya' => $permintaanSaya,
            'pemindahbukuan' => $riwayatQuery->latest('tanggal')->latest('id')->paginate(10),
        ])->layout('layouts.app');
    }
}
