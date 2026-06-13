<?php

namespace App\Exports;

use App\Models\Toko;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TokoExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return Toko::all(['kode_toko_baru', 'kode_toko_lama']);
    }

    public function headings(): array
    {
        return ['Kode Toko Baru', 'Kode Toko Lama'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
