<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MahasiswaExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Mahasiswa::with('prodi')->get();
    }

    // Header Excel
    public function headings(): array
    {
        return ['ID MHS', 'NIM', 'NAMA LENGKAP', 'PROGRAM STUDI', 'ANGKATAN', 'STATUS'];
    }

    // Mapping kolom
    public function map($mhs): array
    {
        return [
            $mhs->id_mhs,
            $mhs->nim,
            $mhs->nama_lengkap,
            $mhs->prodi->nama_prodi ?? '-',
            $mhs->angkatan,
            $mhs->status,
        ];
    }
}
