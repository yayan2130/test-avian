<?php

namespace App\Http\Controllers;

use App\Exports\TransaksiTokoExport;
use App\Exports\TransaksiTokoRawExport;
use App\Imports\TransaksiTokoImport;
use App\Models\TransaksiToko;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class TransaksiTokoController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdminToko()) {
            $kode      = (int) $user->kode_akun;
            $transaksi = TransaksiToko::where('kode_toko', $kode)->orderBy('id')->paginate(15, ['*'], 'page_transaksi');

            $overviewQuery = DB::table('table_b as b')
                ->selectRaw('COALESCE(a.kode_toko_baru, b.kode_toko) AS kode_toko_baru')
                ->selectRaw('SUM(b.nominal_transaksi) AS nominal_transaksi')
                ->leftJoin('table_a as a', 'b.kode_toko', '=', 'a.kode_toko_lama')
                ->where(DB::raw('COALESCE(a.kode_toko_baru, b.kode_toko)'), $kode)
                ->groupByRaw('COALESCE(a.kode_toko_baru, b.kode_toko)')
                ->orderByRaw('COALESCE(a.kode_toko_baru, b.kode_toko)');
        } else {
            $transaksi = TransaksiToko::orderBy('id')->paginate(15, ['*'], 'page_transaksi');

            $overviewQuery = DB::table('table_b as b')
                ->selectRaw('COALESCE(a.kode_toko_baru, b.kode_toko) AS kode_toko_baru')
                ->selectRaw('SUM(b.nominal_transaksi) AS nominal_transaksi')
                ->leftJoin('table_a as a', 'b.kode_toko', '=', 'a.kode_toko_lama')
                ->groupByRaw('COALESCE(a.kode_toko_baru, b.kode_toko)')
                ->orderByRaw('COALESCE(a.kode_toko_baru, b.kode_toko)');
        }

        $overview   = (clone $overviewQuery)->paginate(15, ['*'], 'page_overview');
        $grandTotal = $user->isAdminToko()
            ? TransaksiToko::where('kode_toko', (int) $user->kode_akun)->sum('nominal_transaksi')
            : DB::table('table_b')->sum('nominal_transaksi');

        return view('transaksi-toko.index', compact('transaksi', 'overview', 'grandTotal'));
    }

    public function create()
    {
        $user     = auth()->user();
        $tokoList = $user->isAdminToko()
            ? \App\Models\Toko::where('kode_toko_baru', (int) $user->kode_akun)->get(['kode_toko_baru', 'kode_toko_lama'])
            : \App\Models\Toko::orderBy('kode_toko_baru')->get(['kode_toko_baru', 'kode_toko_lama']);

        return view('transaksi-toko.create', compact('tokoList'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'kode_toko'         => ['required', 'integer', 'exists:table_a,kode_toko_baru'],
            'nominal_transaksi' => ['required', 'numeric', 'min:0'],
        ]);

        if ($user->isAdminToko() && (int) $request->kode_toko !== (int) $user->kode_akun) {
            abort(403, 'Akses ditolak.');
        }

        TransaksiToko::create($request->only('kode_toko', 'nominal_transaksi'));

        return redirect()->route('transaksi-toko.index')
            ->with('success', 'Data transaksi berhasil ditambahkan.');
    }

    public function edit(TransaksiToko $transaksiToko)
    {
        $user = auth()->user();

        if ($user->isAdminToko() && $transaksiToko->kode_toko !== (int) $user->kode_akun) {
            abort(403, 'Akses ditolak.');
        }

        $tokoList = $user->isAdminToko()
            ? \App\Models\Toko::where('kode_toko_baru', (int) $user->kode_akun)->get(['kode_toko_baru', 'kode_toko_lama'])
            : \App\Models\Toko::orderBy('kode_toko_baru')->get(['kode_toko_baru', 'kode_toko_lama']);

        return view('transaksi-toko.edit', ['transaksi' => $transaksiToko, 'tokoList' => $tokoList]);
    }

    public function update(Request $request, TransaksiToko $transaksiToko)
    {
        $user = auth()->user();

        if ($user->isAdminToko() && $transaksiToko->kode_toko !== (int) $user->kode_akun) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'kode_toko'         => ['required', 'integer', 'exists:table_a,kode_toko_baru'],
            'nominal_transaksi' => ['required', 'numeric', 'min:0'],
        ]);

        if ($user->isAdminToko() && (int) $request->kode_toko !== (int) $user->kode_akun) {
            abort(403, 'Akses ditolak.');
        }

        $transaksiToko->update($request->only('kode_toko', 'nominal_transaksi'));

        return redirect()->route('transaksi-toko.index')
            ->with('success', 'Data transaksi berhasil diperbarui.');
    }

    public function destroy(TransaksiToko $transaksiToko)
    {
        $user = auth()->user();

        if ($user->isAdminToko() && $transaksiToko->kode_toko !== (int) $user->kode_akun) {
            abort(403, 'Akses ditolak.');
        }

        $transaksiToko->delete();

        return redirect()->route('transaksi-toko.index')
            ->with('success', 'Data transaksi berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ]);

        Excel::import(new TransaksiTokoImport, $request->file('file'));

        return redirect()->route('transaksi-toko.index')
            ->with('success', 'Import data transaksi berhasil.');
    }

    public function exportExcel()
    {
        return Excel::download(new TransaksiTokoExport, 'transaksi-toko-' . date('Ymd') . '.xlsx');
    }

    public function exportRawExcel()
    {
        return Excel::download(new TransaksiTokoRawExport, 'transaksi-semua-' . date('Ymd') . '.xlsx');
    }

    public function exportRawPdf()
    {
        $data = TransaksiToko::orderBy('id')->get();
        $pdf  = Pdf::loadView('exports.transaksi-raw-pdf', compact('data'))->setPaper('a4', 'portrait');
        return $pdf->download('transaksi-semua-' . date('Ymd') . '.pdf');
    }

    public function exportPdf()
    {
        $data = DB::table('table_b as b')
            ->selectRaw('COALESCE(a.kode_toko_baru, b.kode_toko) AS kode_toko_baru')
            ->selectRaw('SUM(b.nominal_transaksi) AS nominal_transaksi')
            ->leftJoin('table_a as a', 'b.kode_toko', '=', 'a.kode_toko_lama')
            ->groupByRaw('COALESCE(a.kode_toko_baru, b.kode_toko)')
            ->orderByRaw('COALESCE(a.kode_toko_baru, b.kode_toko)')
            ->get();

        $pdf = Pdf::loadView('exports.transaksi-pdf', compact('data'))->setPaper('a4', 'portrait');
        return $pdf->download('transaksi-toko-' . date('Ymd') . '.pdf');
    }
}
