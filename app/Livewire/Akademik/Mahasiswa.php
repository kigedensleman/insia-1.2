<?php

namespace App\Livewire\Akademik;

use Livewire\Component;
use App\Models\Mahasiswa as ModelMahasiswa;
use App\Models\ProgramStudi;
use Livewire\WithPagination;
use App\Exports\MahasiswaExport;
use App\Imports\MahasiswaImport;
use Maatwebsite\Excel\Facades\Excel;
use Livewire\WithFileUploads;
use App\Exports\MahasiswaTemplateExport;
use Illuminate\Support\Facades\DB;


class Mahasiswa extends Component
{
    use WithPagination;
    use WithFileUploads; // Penting untuk upload file
    // Properti Form
    public $nim, $nama_lengkap, $program_studi_id, $angkatan, $status = 'aktif', $info_mahasiswa;
    public $mahasiswa_id; // Untuk menyimpan ID saat edit
    public $cari = '';
    public $file_excel;

    public $id_mhs;
    public bool $formTerbuka = false;
    public ?int $id_mutasi = null;
    public string $opsi_tagihan_mutasi = 'pertahankan';
    public int $jumlah_tunggakan_mutasi = 0;
    public string $alasan_mutasi = '';

    // Penghapusan tunggakan mahasiswa yang sudah mutasi (khusus superadmin).
    public ?int $id_hapus_tunggakan = null;
    public string $alasan_hapus_tunggakan = '';
    
    // Reset halaman jika sedang mencari
    public function updatedCari() { $this->resetPage(); }

   public function simpan()
{
    $statusDiizinkan = ['aktif', 'non-aktif', 'cuti'];
    if ($this->mahasiswa_id && ModelMahasiswa::whereKey($this->mahasiswa_id)->value('status') === 'mutasi') {
        $statusDiizinkan[] = 'mutasi';
    }
    $this->validate([
        'nim' => 'nullable|string|max:255',
        'nama_lengkap' => 'required|min:3',
        'program_studi_id' => 'required|exists:program_studi,id',
        'angkatan' => 'required|integer|min:1900',
        'status' => 'required|in:' . implode(',', $statusDiizinkan),
    ]);

    $mhs = $this->mahasiswa_id
        ? ModelMahasiswa::findOrFail($this->mahasiswa_id)
        : new ModelMahasiswa();

    $mhs->fill([
        'nim' => $this->nim ?: null,
        'nama_lengkap' => $this->nama_lengkap,
        'program_studi_id' => $this->program_studi_id,
        'angkatan' => $this->angkatan,
        'status' => $this->status,
    ]);
    $mhs->save();

    // Akun login hanya dibuat jika mahasiswa sudah memiliki NIM.
    if ($this->nim) {
        $user = \App\Models\User::updateOrCreate(
            ['email' => $this->nim . '@kampus.ac.id'],
            [
                'name' => $this->nama_lengkap,
                'password' => \Illuminate\Support\Facades\Hash::make($this->nim),
                'peran' => 'mahasiswa',
            ]
        );
        $mhs->update(['user_id' => $user->id]);
    } else {
        $mhs->update(['user_id' => null]);
    }

    session()->flash('pesan', $this->nim
        ? 'Mahasiswa dan akun login berhasil disimpan. Password default adalah NIM.'
        : 'Data mahasiswa berhasil disimpan. Akun login akan dibuat setelah NIM diisi.');
    $this->batal();
}

    public function edit($id)
    {
        $mhs = ModelMahasiswa::findOrFail($id);
        $this->formTerbuka = true;
        $this->mahasiswa_id = $mhs->id_mhs;
        $this->id_mhs = $mhs->id_mhs;
        $this->nim = $mhs->nim;
        $this->nama_lengkap = $mhs->nama_lengkap;
        $this->program_studi_id = $mhs->program_studi_id;
        $this->angkatan = $mhs->angkatan;
        $this->status = $mhs->status;
    }

    public function mulaiMutasi(int $id): void
    {
        $mahasiswa = ModelMahasiswa::findOrFail($id);
        if ($mahasiswa->status === 'mutasi') {
            session()->flash('error', 'Mahasiswa ini sudah berstatus mutasi.');
            return;
        }

        $this->batal();
        $this->batalHapusTunggakan();
        $this->id_mutasi = $mahasiswa->id_mhs;
        $this->info_mahasiswa = $mahasiswa->nama_lengkap . ' (' . ($mahasiswa->nim ?: '-') . ')';
        $this->opsi_tagihan_mutasi = 'pertahankan';
        $this->alasan_mutasi = '';
        $this->jumlah_tunggakan_mutasi = \App\Models\TagihanMahasiswa::where('mahasiswa_id', $mahasiswa->id_mhs)
            ->whereIn('status', ['belum_bayar', 'sebagian'])
            ->count();
    }

    public function batalMutasi(): void
    {
        $this->reset(['id_mutasi', 'opsi_tagihan_mutasi', 'jumlah_tunggakan_mutasi', 'info_mahasiswa', 'alasan_mutasi']);
        $this->opsi_tagihan_mutasi = 'pertahankan';
        $this->resetValidation();
    }

    public function prosesMutasi(): void
    {
        $this->validate([
            'id_mutasi' => 'required|integer|exists:mahasiswa,id_mhs',
            'opsi_tagihan_mutasi' => 'required|in:hapus,pertahankan',
            'alasan_mutasi' => 'required|string|min:8|max:1000',
        ]);

        try {
            $jumlahDihapus = app(\App\Services\MutasiMahasiswaService::class)->mutasikan(
                $this->id_mutasi,
                $this->opsi_tagihan_mutasi === 'hapus',
                $this->alasan_mutasi,
                auth()->user()
            );
        } catch (\RuntimeException $exception) {
            session()->flash('error', $exception->getMessage());
            return;
        }

        $pesan = 'Status mahasiswa diperbarui menjadi Mutasi.';
        if ($this->opsi_tagihan_mutasi === 'hapus') {
            $pesan .= " {$jumlahDihapus} tagihan tertunggak dihapus. Pembayaran yang sudah diterima tetap tersimpan.";
        } else {
            $pesan .= ' Seluruh tagihan tertunggak tetap dipertahankan.';
        }
        $this->batalMutasi();
        session()->flash('pesan', $pesan);
    }

    public function mulaiHapusTunggakan(int $id): void
    {
        abort_unless(auth()->user()?->peran === 'superadmin', 403);
        $mahasiswa = ModelMahasiswa::findOrFail($id);

        $this->batal();
        $this->batalMutasi();
        $this->id_hapus_tunggakan = $mahasiswa->id_mhs;
        $this->info_mahasiswa = $mahasiswa->nama_lengkap . ' (' . ($mahasiswa->nim ?: '-') . ')';
        $this->alasan_hapus_tunggakan = '';
    }

    public function batalHapusTunggakan(): void
    {
        $this->reset(['id_hapus_tunggakan', 'alasan_hapus_tunggakan', 'info_mahasiswa']);
        $this->resetValidation();
    }

    public function prosesHapusTunggakan(): void
    {
        abort_unless(auth()->user()?->peran === 'superadmin', 403);
        $this->validate([
            'id_hapus_tunggakan' => 'required|integer|exists:mahasiswa,id_mhs',
            'alasan_hapus_tunggakan' => 'required|string|min:8|max:1000',
        ]);

        try {
            $jumlah = app(\App\Services\MutasiMahasiswaService::class)->hapusTunggakan(
                $this->id_hapus_tunggakan,
                $this->alasan_hapus_tunggakan,
                auth()->user()
            );
        } catch (\RuntimeException $exception) {
            session()->flash('error', $exception->getMessage());
            return;
        }

        $this->batalHapusTunggakan();
        session()->flash('pesan', "{$jumlah} tagihan tertunggak dihapus. Pembayaran yang sudah diterima tetap tersimpan.");
    }

    public function kembalikanDariMutasi(int $id): void
    {
        try {
            DB::transaction(function () use ($id) {
                $mahasiswa = ModelMahasiswa::whereKey($id)->lockForUpdate()->firstOrFail();
                if ($mahasiswa->status !== 'mutasi') {
                    throw new \RuntimeException('Mahasiswa ini tidak berstatus mutasi.');
                }

                $mahasiswa->status = 'aktif';
                $mahasiswa->save();
            });
        } catch (\RuntimeException $exception) {
            session()->flash('error', $exception->getMessage());
            return;
        }

        session()->flash('pesan', 'Status mahasiswa berhasil dikembalikan menjadi Aktif. Tagihan yang sebelumnya dihapus tidak dipulihkan.');
    }

    public function batal()
    {
        $this->reset(['nim', 'nama_lengkap', 'program_studi_id', 'angkatan', 'status', 'mahasiswa_id', 'id_mhs']);
        $this->formTerbuka = false;
    }

    public function bukaForm()
    {
        $this->formTerbuka = true;
    }

  public function hapus($id)
{
    $mhs = ModelMahasiswa::findOrFail($id);
    // Cek apakah mahasiswa sudah punya tagihan, termasuk yang sudah diarsipkan.
    $adaTagihan = \App\Models\TagihanMahasiswa::withTrashed()->where('mahasiswa_id', $id)->exists();

    if ($adaTagihan) {
        session()->flash('error', "Gagal! Mahasiswa ini tidak bisa dihapus karena sudah memiliki riwayat keuangan.");
        return;
    }

    $mhs->delete();
    session()->flash('pesan', 'Data mahasiswa berhasil dihapus.');
}

    public function render()
    {
        return view('livewire.akademik.mahasiswa', [
            'daftar_mahasiswa' => ModelMahasiswa::with('prodi')
                ->withCount(['tagihan as jumlah_tunggakan' => fn ($q) => $q->whereIn('status', ['belum_bayar', 'sebagian'])])
                ->where('nama_lengkap', 'like', '%' . $this->cari . '%')
                ->orWhere('nim', 'like', '%' . $this->cari . '%')
                ->latest()
                ->paginate(10),
            'daftar_prodi' => ProgramStudi::all()
        ])->layout('layouts.app');
    }

    public function exportExcel()
{
    return Excel::download(new MahasiswaExport, 'daftar_mahasiswa.xlsx');
}

public function importExcel()
{
    $this->validate([
            'file_excel' => 'required|file|mimes:xlsx,xls|max:40960'
    ], [
        'file_excel.required' => 'Pilih file Excel terlebih dahulu.',
        'file_excel.file' => 'File gagal diunggah oleh server. Periksa folder upload sementara dan izin penyimpanannya.',
        'file_excel.mimes' => 'Format file harus .xlsx atau .xls.',
        'file_excel.max' => 'Ukuran file maksimal 40 MB.',
    ]);

    $import = new MahasiswaImport();

    try {
        Excel::import($import, $this->file_excel->getRealPath());
    } catch (\Throwable $e) {
        report($e);
        session()->flash('error', "Import gagal. Penyebab: {$e->getMessage()}");
        return;
    }

    $pesan = "Import selesai: {$import->ditambahkan} data baru ditambahkan, {$import->diperbarui} data diperbarui.";
    if ($import->dilewati > 0) {
        $pesan .= " {$import->dilewati} data dilewati.";
    }
    if ($import->catatan) {
        $pesan .= ' Catatan: ' . implode(' | ', array_slice($import->catatan, 0, 3));
    }
    session()->flash($import->dilewati ? 'error' : 'pesan', $pesan);
    $this->file_excel = null;
}
public function downloadTemplate()
{
    return Excel::download(new MahasiswaTemplateExport, 'template_mahasiswa.xlsx');
}
}
