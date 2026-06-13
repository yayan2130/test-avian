<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $tokoList  = DB::table('table_a')->orderBy('kode_toko_baru')->limit(3)->pluck('kode_toko_baru');
        $salesList = DB::table('table_d')->orderBy('kode_sales')->limit(3)->pluck('kode_sales');

        User::firstOrCreate(['email' => 'admin.marketing@avian.com'], [
            'name'     => 'Admin Marketing',
            'password' => bcrypt('password'),
            'role'     => 'admin_marketing',
        ]);

        foreach ($tokoList as $i => $kodeToko) {
            $n = $i + 1;
            User::firstOrCreate(['email' => "toko{$n}@avian.com"], [
                'name'      => "Admin Toko #{$n}",
                'password'  => bcrypt('password'),
                'role'      => 'admin_toko',
                'kode_akun' => (string) $kodeToko,
            ]);
        }

        foreach ($salesList as $i => $kodeSales) {
            $n = $i + 1;
            User::firstOrCreate(['email' => "sales{$n}@avian.com"], [
                'name'      => "Akun Sales #{$n}",
                'password'  => bcrypt('password'),
                'role'      => 'sales',
                'kode_akun' => $kodeSales,
            ]);
        }
    }
}
