<x-app-layout>
    <x-slot name="title">Dashboard &mdash; {{ config('app.name') }}</x-slot>
    <x-slot name="heading">Dashboard</x-slot>

    @php $user = auth()->user(); @endphp

    {{-- Welcome banner --}}
    <div class="mb-6 bg-gradient-to-r from-blue-600 to-blue-700 rounded-xl p-6 text-white shadow-md shadow-blue-600/20">
        <h2 class="text-lg font-semibold">Selamat datang, {{ $user->name }}!</h2>
        <p class="text-blue-100 text-sm mt-1">
            @if($user->isAdminMarketing())
                Berikut adalah ringkasan performa seluruh toko dan sales.
            @elseif($user->isAdminToko())
                Berikut adalah ringkasan transaksi toko Anda (kode toko: <strong>{{ $user->kode_akun }}</strong>).
            @else
                Berikut adalah progress penjualan Anda (kode sales: <strong>{{ $user->kode_akun }}</strong>).
            @endif
        </p>
    </div>

    {{-- Stat cards --}}
    @if($user->isAdminMarketing())
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
            @foreach ([
                ['label' => 'Total Transaksi', 'value' => number_format($totalTransaksi), 'sub' => 'Data transaksi toko', 'icon' => 'M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z', 'color' => 'blue'],
                ['label' => 'Total Pendapatan', 'value' => 'Rp ' . number_format($totalPendapatan, 0, ',', '.'), 'sub' => 'Total nominal transaksi', 'icon' => 'M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z', 'color' => 'green'],
                ['label' => 'Jumlah Toko', 'value' => number_format($jumlahToko), 'sub' => 'Toko terdaftar', 'icon' => 'M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z', 'color' => 'purple'],
                ['label' => 'Jumlah Sales', 'value' => number_format($jumlahSales), 'sub' => 'Sales terdaftar', 'icon' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z', 'color' => 'orange'],
            ] as $stat)
                @php
                    $colors = [
                        'blue'   => ['bg' => 'bg-blue-50',   'icon' => 'text-blue-600'],
                        'green'  => ['bg' => 'bg-green-50',  'icon' => 'text-green-600'],
                        'purple' => ['bg' => 'bg-purple-50', 'icon' => 'text-purple-600'],
                        'orange' => ['bg' => 'bg-orange-50', 'icon' => 'text-orange-600'],
                    ];
                    $c = $colors[$stat['color']];
                @endphp
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium">{{ $stat['label'] }}</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stat['value'] }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $stat['sub'] }}</p>
                        </div>
                        <div class="w-10 h-10 {{ $c['bg'] }} rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 {{ $c['icon'] }}" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}" />
                            </svg>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    @elseif($user->isAdminToko())
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Total Transaksi</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($totalTransaksi) }}</p>
                        <p class="text-xs text-gray-400 mt-1">Toko kode {{ $user->kode_akun }}</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Total Pendapatan</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                        <p class="text-xs text-gray-400 mt-1">Total nominal transaksi toko</p>
                    </div>
                    <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

    @else {{-- sales --}}
        @if($salesRow)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium">Kode Sales</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1 font-mono">{{ $salesRow->kode_sales }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $salesRow->nama_sales }}</p>
                        </div>
                        <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium">Total Penjualan</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">
                                @if($salesRow->total_penjualan > 0)
                                    Rp {{ number_format($salesRow->total_penjualan, 0, ',', '.') }}
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </p>
                            <p class="text-xs text-gray-400 mt-1">Total penjualan area Anda</p>
                        </div>
                        <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 text-sm rounded-lg px-4 py-3 mb-6">
                Akun sales ini ({{ $user->kode_akun }}) tidak ditemukan dalam data sales. Hubungi Admin Marketing.
            </div>
        @endif
    @endif

    {{-- Quick link --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-700">Akses Cepat</h3>
        </div>
        <div class="p-4 flex flex-wrap gap-3">
            @if($user->isAdminMarketing() || $user->isAdminToko())
                <a href="{{ route('transaksi-toko.index') }}"
                   class="px-4 py-2 text-sm font-medium bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors">
                    Transaksi Toko
                </a>
            @endif
            @if($user->isAdminMarketing() || $user->isSales())
                <a href="{{ route('sales.index') }}"
                   class="px-4 py-2 text-sm font-medium bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors">
                    Data Sales
                </a>
            @endif
            @if($user->isAdminMarketing())
                <a href="{{ route('toko.index') }}"
                   class="px-4 py-2 text-sm font-medium bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors">
                    Data Toko
                </a>
                <a href="{{ route('penempatan-sales.index') }}"
                   class="px-4 py-2 text-sm font-medium bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors">
                    Penempatan Sales
                </a>
            @endif
        </div>
    </div>

</x-app-layout>
