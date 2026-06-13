<?php

namespace App\Imports;

use App\Models\PenempatanSales;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class PenempatanSalesImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        return new PenempatanSales([
            'kode_toko'  => $row['kode_toko'],
            'area_sales' => $row['area_sales'],
        ]);
    }

    public function rules(): array
    {
        return [
            'kode_toko'  => ['required', 'integer'],
            'area_sales' => ['required', 'string', 'max:10'],
        ];
    }
}
