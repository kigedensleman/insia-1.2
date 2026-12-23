<?php

namespace App\Livewire\Mahasiswa;

use Livewire\Component;
use App\Models\TagihanMahasiswa;
use App\Models\Mahasiswa;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TagihanSaya extends Component
{
    use WithFileUploads;

    public $id_tagihan_dipilih;
    public $foto_bukti;
    public $nominal_bayar;

    public function setTagihan($id) {
        $mhs = Mahasiswa::where('user_id', Auth::id())->firstOrFail();
        $tagihan = TagihanMahasiswa::where('mahasiswa_id', $mhs->id_mhs)->findOrFail($id);

        $this->id_tagihan_dipilih = $tagihan->id;
        $this->nominal_bayar = $tagihan->nominal_pengajuan ?: $tagihan->sisa_nominal;
        $this->foto_bukti = null;
    }

    public function simpanBukti()
    {
        $mhs = Mahasiswa::where('user_id', Auth::id())->firstOrFail();
        $tagihan = TagihanMahasiswa::where('mahasiswa_id', $mhs->id_mhs)
            ->findOrFail($this->id_tagihan_dipilih);
        $sisa = (float) ($tagihan->sisa_nominal ?? $tagihan->total_harus_bayar);

        if ($sisa <= 0 || $tagihan->status === 'lunas') {
            session()->flash('error', 'Tagihan ini sudah lunas.');
            return;
        }

        $this->validate([
            'foto_bukti' => 'required|image|max:2048',
            'nominal_bayar' => 'required|numeric|min:1|max:' . $sisa,
            'id_tagihan_dipilih' => 'required'
        ], [
            'foto_bukti.required' => 'Pilih file foto bukti transfer dulu.',
            'foto_bukti.image' => 'File harus berupa gambar (JPG/PNG).',
            'foto_bukti.max' => 'Ukuran file maksimal 2MB.',
            'nominal_bayar.required' => 'Isi nominal cicilan yang dibayarkan.',
            'nominal_bayar.numeric' => 'Nominal cicilan harus berupa angka.',
            'nominal_bayar.min' => 'Nominal cicilan harus lebih besar dari 0.',
            'nominal_bayar.max' => 'Nominal cicilan tidak boleh melebihi sisa kewajiban.',
        ]);

        try {
            $nama_file = $this->foto_bukti->store('bukti_transfer', 'public');

            DB::transaction(function () use ($mhs, $nama_file) {
                $tagihanTerkunci = TagihanMahasiswa::where('mahasiswa_id', $mhs->id_mhs)
                    ->whereKey($this->id_tagihan_dipilih)
                    ->whereIn('status', ['belum_bayar', 'sebagian'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $sisaTerkini = (float) ($tagihanTerkunci->sisa_nominal ?? $tagihanTerkunci->total_harus_bayar);
                if ($sisaTerkini <= 0 || (float) $this->nominal_bayar > $sisaTerkini) {
                    throw new \RuntimeException('Sisa tagihan berubah atau sudah lunas. Muat ulang halaman sebelum mengajukan pembayaran.');
                }

                $tagihanTerkunci->update([
                    'bukti_pembayaran' => $nama_file,
                    'nominal_pengajuan' => $this->nominal_bayar,
                    'tanggal_pengajuan' => now(),
                ]);
            });

            $this->reset(['foto_bukti', 'nominal_bayar', 'id_tagihan_dipilih']);
            session()->flash('pesan', '✅ Pengajuan cicilan berhasil dikirim. Admin akan memverifikasi nominal tersebut.');
            
        } catch (\Throwable $e) {
            if (isset($nama_file)) {
                Storage::disk('public')->delete($nama_file);
            }
            session()->flash('error', 'Sisa tagihan berubah atau pengajuan gagal disimpan. Muat ulang halaman dan coba kembali.');
        }
    }

public function render()
{
    $mhs = \App\Models\Mahasiswa::where('user_id', auth()->id())->first();

    // Jika user yang login tidak ada di tabel mahasiswa (kasus register mandiri tadi)
    if (!$mhs) {
        return view('livewire.mahasiswa.tagihan-saya', [
            'tagihan' => []
        ])->layout('layouts.app'); 
    }

    $tagihan = \App\Models\TagihanMahasiswa::with([
        'kategori', 'periode',
        'pembayaran' => fn ($query) => $query
            ->where(function ($statusQuery) {
                $statusQuery->where('status', '!=', 'dibatalkan')
                    ->orWhereNull('status');
            })
            ->orderByDesc('tanggal_bayar')
            ->orderByDesc('id'),
    ])
                ->where('mahasiswa_id', $mhs->id_mhs)
                ->get();

    return view('livewire.mahasiswa.tagihan-saya', [
        'tagihan' => $tagihan
    ])->layout('layouts.app'); // <--- PASTIKAN ADA BARIS INI
}
}
