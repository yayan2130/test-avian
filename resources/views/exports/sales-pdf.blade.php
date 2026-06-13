<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #111; margin: 0; padding: 20px; }
        h2 { font-size: 16px; margin-bottom: 4px; }
        .sub { font-size: 11px; color: #666; margin-bottom: 6px; }
        .info { font-size: 10px; color: #888; margin-bottom: 20px; font-style: italic; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1e3a5f; color: #fff; text-align: left; padding: 8px 10px; font-size: 11px; }
        th.text-right { text-align: right; }
        td { padding: 7px 10px; border-bottom: 1px solid #e5e7eb; }
        tr:nth-child(even) td { background: #f9fafb; }
        .text-right { text-align: right; }
        tfoot td { font-weight: bold; border-top: 2px solid #1e3a5f; background: #f0f4f8; }
        .footer { margin-top: 24px; font-size: 10px; color: #999; text-align: right; }
    </style>
</head>
<body>
    <h2>Data Sales</h2>
    <div class="sub">Dicetak pada: {{ now()->format('d/m/Y H:i') }}</div>
    <div class="info">Total Penjualan dihitung berdasarkan sales dengan kode tertinggi per area yang memiliki penempatan di toko.</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Sales</th>
                <th>Nama Sales</th>
                <th class="text-right">Total Penjualan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->kode_sales }}</td>
                    <td>{{ $row->nama_sales }}</td>
                    <td class="text-right">
                        @if ($row->total_penjualan > 0)
                            Rp {{ number_format($row->total_penjualan, 2, ',', '.') }}
                        @else
                            &mdash;
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align:center;color:#999;">Tidak ada data</td></tr>
            @endforelse
        </tbody>
        @if ($data->count())
            <tfoot>
                <tr>
                    <td colspan="3">Total</td>
                    <td class="text-right">Rp {{ number_format($data->sum('total_penjualan'), 2, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="footer">Total: {{ $data->count() }} sales</div>
</body>
</html>
