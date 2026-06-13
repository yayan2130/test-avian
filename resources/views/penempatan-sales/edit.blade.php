<x-app-layout>
    <x-slot name="title">Edit Penempatan &mdash; {{ config('app.name') }}</x-slot>
    <x-slot name="heading">Edit Penempatan Sales</x-slot>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <form method="POST" action="{{ route('penempatan-sales.update', $penempatan->getKey()) }}" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kode Toko <span class="text-red-500">*</span></label>
                    <input type="number" name="kode_toko" value="{{ old('kode_toko', $penempatan->kode_toko) }}" required
                           class="w-full px-4 py-2.5 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('kode_toko') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                    @error('kode_toko') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Area Sales <span class="text-red-500">*</span></label>
                    <input type="text" name="area_sales" value="{{ old('area_sales', $penempatan->area_sales) }}" maxlength="10" required
                           class="w-full px-4 py-2.5 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('area_sales') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                    @error('area_sales') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors">Simpan Perubahan</button>
                    <a href="{{ route('penempatan-sales.index') }}" class="px-5 py-2.5 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:border-gray-400 transition-colors">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
