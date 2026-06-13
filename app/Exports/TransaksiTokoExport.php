<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransaksiTokoExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return DB::table('table_b as b')
            ->selectRaw('COALESCE(a.kode_toko_baru, b.kode_toko) AS kode_toko_baru')
            ->selectRaw('SUM(b.nominal_transaksi) AS nominal_transaksi')
            ->leftJoin('table_a as a', 'b.kode_toko', '=', 'a.kode_toko_lama')
            ->groupByRaw('COALESCE(a.kode_toko_baru, b.kode_toko)')
            ->orderByRaw('COALESCE(a.kode_toko_baru, b.kode_toko)')
            ->get();
    }

    public function headings(): array
    {
        return ['Kode Toko Baru', 'Nominal Transaksi'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
