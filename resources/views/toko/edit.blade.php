<x-app-layout>
    <x-slot name="title">Edit Toko &mdash; {{ config('app.name') }}</x-slot>
    <x-slot name="heading">Edit Toko</x-slot>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <form method="POST" action="{{ route('toko.update', $toko->kode_toko_baru) }}" class="space-y-4">
                @csrf @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kode Toko Baru</label>
                    <input type="number" value="{{ $toko->kode_toko_baru }}" disabled
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-200 bg-gray-50 text-gray-500 text-sm cursor-not-allowed">
                    <p class="mt-1 text-xs text-gray-400">Kode toko baru tidak dapat diubah</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kode Toko Lama</label>
                    <input type="number" name="kode_toko_lama" value="{{ old('kode_toko_lama', $toko->kode_toko_lama) }}"
                           class="w-full px-4 py-2.5 rounded-lg border text-gray-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                                  {{ $errors->has('kode_toko_lama') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                    @error('kode_toko_lama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                            class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('toko.index') }}"
                       class="px-5 py-2.5 border border-gray-300 hover:border-gray-400 text-gray-600 text-sm font-medium rounded-lg transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</x-app-layout>
