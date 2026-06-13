<?php

namespace App\Http\Controllers;

use App\Exports\PenempatanSalesExport;
use App\Imports\PenempatanSalesImport;
use App\Models\PenempatanSales;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class PenempatanSalesController extends Controller
{
    public function index()
    {
        $data = PenempatanSales::paginate(15);
        return view('penempatan-sales.index', compact('data'));
    }

    public function create()
    {
        return view('penempatan-sales.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_toko'  => ['required', 'integer'],
            'area_sales' => ['required', 'string', 'max:10'],
        ]);

        PenempatanSales::create($request->only('kode_toko', 'area_sales'));

        return redirect()->route('penempatan-sales.index')
            ->with('success', 'Data penempatan sales berhasil ditambahkan.');
    }

    public function edit(PenempatanSales $penempatanSales)
    {
        return view('penempatan-sales.edit', ['penempatan' => $penempatanSales]);
    }

    public function update(Request $request, PenempatanSales $penempatanSales)
    {
        $request->validate([
            'kode_toko'  => ['required', 'integer'],
            'area_sales' => ['required', 'string', 'max:10'],
        ]);

        $penempatanSales->update($request->only('kode_toko', 'area_sales'));

        return redirect()->route('penempatan-sales.index')
            ->with('success', 'Data penempatan sales berhasil diperbarui.');
    }

    public function destroy(PenempatanSales $penempatanSales)
    {
        $penempatanSales->delete();

        return redirect()->route('penempatan-sales.index')
            ->with('success', 'Data penempatan sales berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ]);

        Excel::import(new PenempatanSalesImport, $request->file('file'));

        return redirect()->route('penempatan-sales.index')
            ->with('success', 'Import data penempatan sales berhasil.');
    }

    public function exportExcel()
    {
        return Excel::download(new PenempatanSalesExport, 'penempatan-sales-' . date('Ymd') . '.xlsx');
    }

    public function exportPdf()
    {
        $data = PenempatanSales::all();
        $pdf = Pdf::loadView('exports.penempatan-pdf', compact('data'))->setPaper('a4', 'portrait');
        return $pdf->download('penempatan-sales-' . date('Ymd') . '.pdf');
    }
}
