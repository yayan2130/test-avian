<?php

namespace App\Imports;

use App\Models\Toko;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class TokoImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        return new Toko([
            'kode_toko_baru' => $row['kode_toko_baru'],
            'kode_toko_lama' => $row['kode_toko_lama'] ?? null,
        ]);
    }

    public function rules(): array
    {
        return [
            'kode_toko_baru' => ['required', 'integer'],
            'kode_toko_lama' => ['nullable', 'integer'],
        ];
    }
}
