<?php

namespace App\Exports;

use App\Models\Alternatif;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AlternatifExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Alternatif::select('nama_lengkap', 'username', 'email')->get();
    }

    public function headings(): array
    {
        return [
            'Nama Lengkap',
            'Username',
            'Email',
        ];
    }
}