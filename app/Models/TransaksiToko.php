<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiToko extends Model
{
    protected $table = 'table_b';
    public $timestamps = false;

    protected $fillable = ['kode_toko', 'nominal_transaksi'];

    protected $casts = [
        'kode_toko'          => 'integer',
        'nominal_transaksi'  => 'decimal:2',
    ];
}
