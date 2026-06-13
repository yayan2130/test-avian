# Dashboard Manajemen Toko & Sales

Aplikasi dashboard berbasis Laravel 13.8 untuk manajemen data toko, transaksi, dan sales. Dilengkapi sistem autentikasi dengan 3 jenis peran pengguna, CRUD lengkap, serta fitur import/export Excel dan PDF.

## Stack

- **Backend**: Laravel 13.8, PHP 8.4
- **Frontend**: Vite, Tailwind CSS v4
- **Database**: MySQL (`test_avian`)
- **Packages**: `maatwebsite/excel`, `barryvdh/laravel-dompdf`

## Setup

```bash
composer setup
php artisan db:seed --class=UserSeeder
```
import test-MySQL.sql ke database `test_avian`


`composer setup` menjalankan: install deps, generate key, migrate, npm install, build assets.

## Menjalankan Aplikasi

```bash
composer dev
```

Menjalankan secara bersamaan: `php artisan serve` + `php artisan queue:listen` + `npm run dev`.

## Akun Default

Semua akun menggunakan password `password`.

| Email | Role | Akses |
|-------|------|-------|
| admin.marketing@avian.com | Admin Marketing | Semua fitur |
| toko1@avian.com | Admin Toko | Transaksi toko sendiri saja |
| toko2@avian.com | Admin Toko | Transaksi toko sendiri saja |
| toko3@avian.com | Admin Toko | Transaksi toko sendiri saja |
| sales1@avian.com | Sales | Progress penjualan area sendiri |
| sales2@avian.com | Sales | Progress penjualan area sendiri |
| sales3@avian.com | Sales | Progress penjualan area sendiri |

## Fitur per Role

### Admin Marketing
- Dashboard dengan 4 stat card (total transaksi, pendapatan, jumlah toko, jumlah sales)
- CRUD penuh untuk Toko, Transaksi Toko, Penempatan Sales, dan Sales
- Import data dari Excel (.xlsx/.xls/.csv)
- Export data ke Excel dan PDF

### Admin Toko
- Dashboard dengan stat transaksi toko sendiri
- CRUD transaksi untuk toko yang terhubung ke akunnya
- Data toko lain tidak bisa diakses

### Akun Sales
- Dashboard dengan progress penjualan area sendiri
- Melihat data leader area (sales dengan kode tertinggi di area yang sama)

## Struktur Database

| Tabel | Model | Keterangan |
|-------|-------|------------|
| `table_a` | `Toko` | Master data toko, PK: `kode_toko_baru` |
| `table_b` | `TransaksiToko` | Transaksi per toko, PK: `id` (auto) |
| `table_c` | `PenempatanSales` | Penempatan sales di toko, PK: `id` (auto) |
| `table_d` | `Sales` | Master data sales, PK: `kode_sales` |

## Testing

```bash
composer test
php artisan test --filter=NamaTest
```

Tests menggunakan SQLite in-memory, bukan MySQL.
