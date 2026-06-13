<x-app-layout>
    <x-slot name="title">Tambah Toko &mdash; {{ config('app.name') }}</x-slot>
    <x-slot name="heading">Tambah Toko</x-slot>

    <div class="max-w-2xl">

        {{-- Tabs --}}
        <div class="flex border-b border-gray-200 mb-6" id="tab-bar">
            <button onclick="switchTab('form')" id="tab-form"
                    class="px-5 py-2.5 text-sm font-medium border-b-2 border-blue-600 text-blue-600 -mb-px transition-colors">
                Form Input
            </button>
            <button onclick="switchTab('excel')" id="tab-excel"
                    class="px-5 py-2.5 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 -mb-px transition-colors">
                Upload Excel
            </button>
        </div>

        {{-- TAB: Form --}}
        <div id="panel-form" class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <form method="POST" action="{{ route('toko.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kode Toko Baru <span class="text-red-500">*</span></label>
                    <input type="number" name="kode_toko_baru" value="{{ old('kode_toko_baru') }}" required
                           class="w-full px-4 py-2.5 rounded-lg border text-gray-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                                  {{ $errors->has('kode_toko_baru') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                    @error('kode_toko_baru') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kode Toko Lama</label>
                    <input type="number" name="kode_toko_lama" value="{{ old('kode_toko_lama') }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-gray-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="mt-1 text-xs text-gray-400">Kosongkan jika toko baru tidak memiliki kode lama</p>
                    @error('kode_toko_lama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                            class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors">
                        Simpan
                    </button>
                    <a href="{{ route('toko.index') }}"
                       class="px-5 py-2.5 border border-gray-300 hover:border-gray-400 text-gray-600 text-sm font-medium rounded-lg transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>

        {{-- TAB: Excel Upload --}}
        <div id="panel-excel" class="hidden bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <form method="POST" action="{{ route('toko.import') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">File Excel (.xlsx / .xls / .csv)</label>
                    <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                           class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0
                                  file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    @error('file') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg text-sm text-blue-700">
                    <p class="font-medium mb-1">Format kolom yang diperlukan:</p>
                    <code class="text-xs bg-blue-100 px-2 py-0.5 rounded">kode_toko_baru</code>
                    <code class="text-xs bg-blue-100 px-2 py-0.5 rounded ml-1">kode_toko_lama</code>
                    <p class="mt-2 text-xs text-blue-600">Baris pertama harus berisi nama kolom (heading row).</p>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                            class="px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-lg transition-colors">
                        Upload & Import
                    </button>
                    <a href="{{ route('toko.index') }}"
                       class="px-5 py-2.5 border border-gray-300 hover:border-gray-400 text-gray-600 text-sm font-medium rounded-lg transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>

    </div>

    <script>
        function switchTab(tab) {
            document.getElementById('panel-form').classList.toggle('hidden', tab !== 'form');
            document.getElementById('panel-excel').classList.toggle('hidden', tab !== 'excel');
            document.getElementById('tab-form').className = tab === 'form'
                ? 'px-5 py-2.5 text-sm font-medium border-b-2 border-blue-600 text-blue-600 -mb-px transition-colors'
                : 'px-5 py-2.5 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 -mb-px transition-colors';
            document.getElementById('tab-excel').className = tab === 'excel'
                ? 'px-5 py-2.5 text-sm font-medium border-b-2 border-blue-600 text-blue-600 -mb-px transition-colors'
                : 'px-5 py-2.5 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 -mb-px transition-colors';
        }
        // If validation error on excel tab, open it
        @if ($errors->has('file'))
            switchTab('excel');
        @endif
    </script>

</x-app-layout>
