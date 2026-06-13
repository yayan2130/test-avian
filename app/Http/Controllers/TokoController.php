<?php

namespace App\Http\Controllers;

use App\Exports\TokoExport;
use App\Imports\TokoImport;
use App\Models\Toko;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class TokoController extends Controller
{
    public function index()
    {
        $data = Toko::paginate(15);
        return view('toko.index', compact('data'));
    }

    public function create()
    {
        return view('toko.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_toko_baru' => ['required', 'integer', 'unique:table_a,kode_toko_baru'],
            'kode_toko_lama' => ['nullable', 'integer'],
        ]);

        Toko::create($request->only('kode_toko_baru', 'kode_toko_lama'));

        return redirect()->route('toko.index')
            ->with('success', 'Data toko berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $toko = Toko::findOrFail($id);
        return view('toko.edit', compact('toko'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_toko_lama' => ['nullable', 'integer'],
        ]);

        $toko = Toko::findOrFail($id);
        $toko->update($request->only('kode_toko_lama'));

        return redirect()->route('toko.index')
            ->with('success', 'Data toko berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Toko::findOrFail($id)->delete();

        return redirect()->route('toko.index')
            ->with('success', 'Data toko berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ]);

        Excel::import(new TokoImport, $request->file('file'));

        return redirect()->route('toko.index')
            ->with('success', 'Import data toko berhasil.');
    }

    public function exportExcel()
    {
        return Excel::download(new TokoExport, 'toko-' . date('Ymd') . '.xlsx');
    }

    public function exportPdf()
    {
        $data = Toko::all();
        $pdf = Pdf::loadView('exports.toko-pdf', compact('data'))->setPaper('a4', 'portrait');
        return $pdf->download('toko-' . date('Ymd') . '.pdf');
    }
}
