<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SalesExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        $sql = "SELECT d.kode_sales,
                       d.nama_sales,
                       COALESCE(SUM(
                           CASE WHEN d.rn = 1 THEN tx.nominal_transaksi END
                       ), 0) AS total_penjualan
                FROM (
                    SELECT kode_sales,
                           nama_sales,
                           LEFT(kode_sales, 1) AS area,
                           ROW_NUMBER() OVER (
                               PARTITION BY LEFT(kode_sales, 1)
                               ORDER BY kode_sales DESC
                           ) AS rn
                    FROM table_d
                ) d
                LEFT JOIN (
                    SELECT c.area_sales AS area,
                           b.nominal_transaksi
                    FROM table_b b
                    LEFT JOIN table_a a ON b.kode_toko = a.kode_toko_lama
                    JOIN table_c c ON COALESCE(a.kode_toko_baru, b.kode_toko) = c.kode_toko
                ) tx ON d.area = tx.area AND d.rn = 1
                GROUP BY d.kode_sales, d.nama_sales
                ORDER BY d.kode_sales";

        return collect(DB::select($sql))->map(fn($row) => [
            $row->kode_sales,
            $row->nama_sales,
            $row->total_penjualan,
        ]);
    }

    public function headings(): array
    {
        return ['Kode Sales', 'Nama Sales', 'Total Penjualan'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
