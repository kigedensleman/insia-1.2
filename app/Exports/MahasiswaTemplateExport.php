<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class MahasiswaTemplateExport implements FromArray, WithHeadings, ShouldAutoSize
{
    // Kita berikan 1 contoh baris agar admin tidak bingung
    public function array(): array
    {
        return [
            [
                '',
                '2024001', 
                'Contoh Nama Mahasiswa', 
                'Isi Sesuai Nama Prodi di Sistem', 
                '2024',
                'aktif'
            ]
        ];
    }

    // Judul Kolom (Sangat Penting: Harus sesuai dengan Import)
    public function headings(): array
    {
        return [
            'id_mhs',
            'nim',
            'nama_lengkap',
            'program_studi',
            'angkatan',
            'status'
        ];
    }
}
