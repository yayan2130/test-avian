<x-app-layout>
    <x-slot name="title">Transaksi Toko &mdash; {{ config('app.name') }}</x-slot>
    <x-slot name="heading">Transaksi Toko</x-slot>

    @if (session('success'))
        <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

        {{-- ===== KIRI: DATA TRANSAKSI ===== --}}
        <div>
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-semibold text-gray-700">Seluruh Transaksi</h2>
                <div class="flex items-center gap-2">
                    @if(auth()->user()->isAdminMarketing())
                        <a href="{{ route('transaksi-toko.export.raw.excel') }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-medium rounded-lg transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                            Excel
                        </a>
                        <a href="{{ route('transaksi-toko.export.raw.pdf') }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-lg transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                            PDF
                        </a>
                    @endif
                    <a href="{{ route('transaksi-toko.create') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Tambah
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50">
                            <th class="px-4 py-2.5 text-left font-semibold text-gray-600 text-xs">Kode Toko</th>
                            <th class="px-4 py-2.5 text-right font-semibold text-gray-600 text-xs">Nominal</th>
                            <th class="px-4 py-2.5 text-right font-semibold text-gray-600 text-xs">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($transaksi as $row)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-2.5 text-gray-900 font-medium">{{ $row->kode_toko }}</td>
                                <td class="px-4 py-2.5 text-right text-gray-700 tabular-nums">
                                    Rp {{ number_format($row->nominal_transaksi, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-2.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('transaksi-toko.edit', $row->id) }}"
                                           class="px-2.5 py-1 text-xs font-medium text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 rounded transition-colors">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('transaksi-toko.destroy', $row->id) }}"
                                              onsubmit="return confirm('Hapus transaksi ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                    class="px-2.5 py-1 text-xs font-medium text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 rounded transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-10 text-center text-gray-400 text-sm">
                                    Belum ada data transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if ($transaksi->hasPages())
                    <div class="px-4 py-3 border-t border-gray-100 text-xs">
                        {{ $transaksi->appends(['page_overview' => request('page_overview')])->links() }}
                    </div>
                @endif

                <div class="px-4 py-2.5 border-t border-gray-100 bg-gray-50 flex justify-between text-xs text-gray-500">
                    <span>{{ $transaksi->firstItem() }}–{{ $transaksi->lastItem() }} dari {{ $transaksi->total() }} transaksi</span>
                    <span class="font-semibold text-gray-700">
                        Halaman {{ $transaksi->currentPage() }}/{{ $transaksi->lastPage() }}
                    </span>
                </div>
            </div>
        </div>

        {{-- ===== KANAN: OVERVIEW PER TOKO ===== --}}
        <div>
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-semibold text-gray-700">Overview per Toko</h2>
                @if(auth()->user()->isAdminMarketing())
                <div class="flex items-center gap-2">
                    <a href="{{ route('transaksi-toko.export.excel') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-medium rounded-lg transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        Excel
                    </a>
                    <a href="{{ route('transaksi-toko.export.pdf') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-lg transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        PDF
                    </a>
                </div>
                @endif
            </div>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50">
                            <th class="px-4 py-2.5 text-left font-semibold text-gray-600 text-xs">Kode Toko Baru</th>
                            <th class="px-4 py-2.5 text-right font-semibold text-gray-600 text-xs">Total Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($overview as $row)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-2.5 text-gray-900 font-medium">{{ $row->kode_toko_baru }}</td>
                                <td class="px-4 py-2.5 text-right font-semibold text-green-700 tabular-nums">
                                    Rp {{ number_format($row->nominal_transaksi, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-4 py-10 text-center text-gray-400 text-sm">
                                    Belum ada data.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($overview->total() > 0)
                        <tfoot>
                            <tr class="border-t-2 border-gray-200 bg-gray-50">
                                <td class="px-4 py-2.5 text-xs font-bold text-gray-700">Grand Total</td>
                                <td class="px-4 py-2.5 text-right text-xs font-bold text-gray-900 tabular-nums">
                                    Rp {{ number_format($grandTotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    @endif
                </table>

                @if ($overview->hasPages())
                    <div class="px-4 py-3 border-t border-gray-100 text-xs">
                        {{ $overview->appends(['page_transaksi' => request('page_transaksi')])->links() }}
                    </div>
                @endif
            </div>
        </div>

    </div>

</x-app-layout>
