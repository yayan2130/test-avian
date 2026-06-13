<?php

namespace App\Http\Controllers;

use App\Exports\SalesExport;
use App\Imports\SalesImport;
use App\Models\Sales;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class SalesController extends Controller
{
    public function salesQueryPublic(): string { return $this->salesQuery(); }

    private function salesQuery(): string
    {
        return "SELECT d.kode_sales,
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
    }

    public function index()
    {
        $data = collect(DB::select($this->salesQuery()));

        if (auth()->user()->isSales()) {
            $area   = substr(auth()->user()->kode_akun, 0, 1);
            $leader = $data->filter(fn($r) => substr($r->kode_sales, 0, 1) === $area)
                           ->sortByDesc('kode_sales')
                           ->first();
            $data = $leader ? collect([$leader]) : collect();
        }

        $user = auth()->user();
        return view('sales.index', compact('data', 'user'));
    }

    public function create()
    {
        return view('sales.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_sales' => ['required', 'string', 'max:255', 'unique:table_d,kode_sales'],
            'nama_sales' => ['required', 'string', 'max:20'],
        ]);

        Sales::create($request->only('kode_sales', 'nama_sales'));

        return redirect()->route('sales.index')
            ->with('success', 'Data sales berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $sales = Sales::findOrFail($id);
        return view('sales.edit', compact('sales'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_sales' => ['required', 'string', 'max:20'],
        ]);

        $sales = Sales::findOrFail($id);
        $sales->update($request->only('nama_sales'));

        return redirect()->route('sales.index')
            ->with('success', 'Data sales berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Sales::findOrFail($id)->delete();

        return redirect()->route('sales.index')
            ->with('success', 'Data sales berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ]);

        Excel::import(new SalesImport, $request->file('file'));

        return redirect()->route('sales.index')
            ->with('success', 'Import data sales berhasil.');
    }

    public function exportExcel()
    {
        return Excel::download(new SalesExport, 'sales-' . date('Ymd') . '.xlsx');
    }

    public function exportPdf()
    {
        $data = collect(DB::select($this->salesQuery()));
        $pdf = Pdf::loadView('exports.sales-pdf', compact('data'))->setPaper('a4', 'portrait');
        return $pdf->download('sales-' . date('Ymd') . '.pdf');
    }
}
