<?php

namespace App\Exports;

use App\Models\TransaksiToko;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransaksiTokoRawExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return TransaksiToko::orderBy('id')->get(['id', 'kode_toko', 'nominal_transaksi']);
    }

    public function headings(): array
    {
        return ['ID', 'Kode Toko', 'Nominal Transaksi'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
