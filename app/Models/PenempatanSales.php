<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenempatanSales extends Model
{
    protected $table = 'table_c';
    public $timestamps = false;

    protected $fillable = ['kode_toko', 'area_sales'];

    protected $casts = [
        'kode_toko' => 'integer',
    ];
}
