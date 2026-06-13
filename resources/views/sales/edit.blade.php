<x-app-layout>
    <x-slot name="title">Edit Sales &mdash; {{ config('app.name') }}</x-slot>
    <x-slot name="heading">Edit Data Sales</x-slot>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <form method="POST" action="{{ route('sales.update', $sales->kode_sales) }}" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kode Sales</label>
                    <input type="text" value="{{ $sales->kode_sales }}" disabled
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-200 bg-gray-50 text-gray-500 text-sm cursor-not-allowed">
                    <p class="mt-1 text-xs text-gray-400">Kode sales tidak dapat diubah</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Sales <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_sales" value="{{ old('nama_sales', $sales->nama_sales) }}" maxlength="20" required
                           class="w-full px-4 py-2.5 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('nama_sales') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                    @error('nama_sales') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors">Simpan Perubahan</button>
                    <a href="{{ route('sales.index') }}" class="px-5 py-2.5 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:border-gray-400 transition-colors">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
