<x-app-layout>
    <x-slot name="title">Data Sales &mdash; {{ config('app.name') }}</x-slot>
    <x-slot name="heading">Data Sales</x-slot>

    @if (session('success'))
        <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(auth()->user()->isAdminMarketing())
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <a href="{{ route('sales.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Sales
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('sales.export.excel') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                Excel
            </a>
            <a href="{{ route('sales.export.pdf') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                PDF
            </a>
        </div>
    </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-100 bg-gray-50 flex items-center gap-2">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
            </svg>
            <span class="text-xs text-gray-500">
                Total Penjualan dihitung berdasarkan sales dengan kode tertinggi per area yang memiliki penempatan di toko.
            </span>
        </div>

        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50">
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Kode Sales</th>
                    @if ($user->isAdminMarketing())
                        <th class="px-5 py-3 text-left font-semibold text-gray-600">Nama Sales</th>
                    @else
                        <th class="px-5 py-3 text-left font-semibold text-gray-600">Nama Leader</th>
                    @endif
                    <th class="px-5 py-3 text-right font-semibold text-gray-600">Total Penjualan</th>
                    @if(auth()->user()->isAdminMarketing())<th class="px-5 py-3 text-right font-semibold text-gray-600">Aksi</th>@endif
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($data as $row)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3 text-gray-900 font-mono font-medium">{{ $row->kode_sales }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $row->nama_sales }}</td>
                        <td class="px-5 py-3 text-right">
                            @if ($row->total_penjualan > 0)
                                <span class="font-semibold text-green-700">
                                    Rp {{ number_format($row->total_penjualan, 2, ',', '.') }}
                                </span>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        @if(auth()->user()->isAdminMarketing())
                        <td class="px-5 py-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('sales.edit', $row->kode_sales) }}"
                                   class="px-3 py-1 text-xs font-medium text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 rounded-md transition-colors">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('sales.destroy', $row->kode_sales) }}"
                                      onsubmit="return confirm('Hapus data sales ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1 text-xs font-medium text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 rounded-md transition-colors">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-12 text-center text-gray-400 text-sm">
                            Belum ada data sales.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if ($data->count())
                <tfoot>
                    <tr class="border-t-2 border-gray-200 bg-gray-50">
                        <td colspan="2" class="px-5 py-3 text-sm font-bold text-gray-700">Total</td>
                        <td class="px-5 py-3 text-right text-sm font-bold text-gray-900">
                            Rp {{ number_format($data->sum('total_penjualan'), 2, ',', '.') }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>

</x-app-layout>
