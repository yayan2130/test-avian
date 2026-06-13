<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\TokoController;
use App\Http\Controllers\TransaksiTokoController;
use App\Http\Controllers\PenempatanSalesController;
use App\Http\Controllers\SalesController;
use App\Models\Toko;
use App\Models\TransaksiToko;
use App\Models\Sales;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->isAdminMarketing()) {
            $stats = [
                'jumlahToko'      => Toko::count(),
                'jumlahSales'     => Sales::count(),
                'totalTransaksi'  => TransaksiToko::count(),
                'totalPendapatan' => TransaksiToko::sum('nominal_transaksi'),
            ];
        } elseif ($user->isAdminToko()) {
            $kode = (int) $user->kode_akun;
            $stats = [
                'totalTransaksi'  => TransaksiToko::where('kode_toko', $kode)->count(),
                'totalPendapatan' => TransaksiToko::where('kode_toko', $kode)->sum('nominal_transaksi'),
            ];
        } else {
            // sales — tampilkan leader area (kode_sales tertinggi di area yang sama)
            $area  = substr($user->kode_akun, 0, 1);
            $rows  = collect(DB::select(app(SalesController::class)->salesQueryPublic()));
            $stats = [
                'salesRow' => $rows->filter(fn($r) => substr($r->kode_sales, 0, 1) === $area)
                                   ->sortByDesc('kode_sales')
                                   ->first(),
            ];
        }

        return view('dashboard', array_merge(['role' => $user->role], $stats));
    })->name('dashboard');

    // ── Admin Marketing only ────────────────────────────────────────────────
    Route::middleware('role:admin_marketing')->group(function () {
        Route::get('toko/export/excel',  [TokoController::class, 'exportExcel'])->name('toko.export.excel');
        Route::get('toko/export/pdf',    [TokoController::class, 'exportPdf'])->name('toko.export.pdf');
        Route::post('toko/import',       [TokoController::class, 'import'])->name('toko.import');
        Route::resource('toko', TokoController::class);

        Route::get('penempatan-sales/export/excel',  [PenempatanSalesController::class, 'exportExcel'])->name('penempatan-sales.export.excel');
        Route::get('penempatan-sales/export/pdf',    [PenempatanSalesController::class, 'exportPdf'])->name('penempatan-sales.export.pdf');
        Route::post('penempatan-sales/import',       [PenempatanSalesController::class, 'import'])->name('penempatan-sales.import');
        Route::resource('penempatan-sales', PenempatanSalesController::class);

        Route::get('sales/export/excel',  [SalesController::class, 'exportExcel'])->name('sales.export.excel');
        Route::get('sales/export/pdf',    [SalesController::class, 'exportPdf'])->name('sales.export.pdf');
        Route::post('sales/import',       [SalesController::class, 'import'])->name('sales.import');
        Route::resource('sales', SalesController::class)->except(['index']);
    });

    // Sales index — semua role (data difilter di controller)
    Route::get('sales', [SalesController::class, 'index'])->name('sales.index');

    // ── Admin Marketing + Admin Toko ────────────────────────────────────────
    Route::middleware('role:admin_marketing,admin_toko')->group(function () {
        Route::get('transaksi-toko/export/excel',     [TransaksiTokoController::class, 'exportExcel'])
            ->name('transaksi-toko.export.excel')->middleware('role:admin_marketing');
        Route::get('transaksi-toko/export/pdf',       [TransaksiTokoController::class, 'exportPdf'])
            ->name('transaksi-toko.export.pdf')->middleware('role:admin_marketing');
        Route::get('transaksi-toko/export/raw/excel', [TransaksiTokoController::class, 'exportRawExcel'])
            ->name('transaksi-toko.export.raw.excel')->middleware('role:admin_marketing');
        Route::get('transaksi-toko/export/raw/pdf',   [TransaksiTokoController::class, 'exportRawPdf'])
            ->name('transaksi-toko.export.raw.pdf')->middleware('role:admin_marketing');
        Route::post('transaksi-toko/import',           [TransaksiTokoController::class, 'import'])
            ->name('transaksi-toko.import')->middleware('role:admin_marketing');
        Route::resource('transaksi-toko', TransaksiTokoController::class);
    });

});
