<?php

namespace App\Exports;

use App\Models\PenempatanSales;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PenempatanSalesExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return PenempatanSales::all(['kode_toko', 'area_sales']);
    }

    public function headings(): array
    {
        return ['Kode Toko', 'Area Sales'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
