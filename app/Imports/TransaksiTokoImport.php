<?php

namespace App\Imports;

use App\Models\TransaksiToko;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class TransaksiTokoImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        return new TransaksiToko([
            'kode_toko'         => $row['kode_toko'],
            'nominal_transaksi' => $row['nominal_transaksi'],
        ]);
    }

    public function rules(): array
    {
        return [
            'kode_toko'         => ['required', 'integer'],
            'nominal_transaksi' => ['required', 'numeric'],
        ];
    }
}
