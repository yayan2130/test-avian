<x-app-layout>
    <x-slot name="title">Edit Transaksi &mdash; {{ config('app.name') }}</x-slot>
    <x-slot name="heading">Edit Transaksi Toko</x-slot>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <form method="POST" action="{{ route('transaksi-toko.update', $transaksi->getKey()) }}" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kode Toko <span class="text-red-500">*</span></label>
                    <select name="kode_toko" required
                            class="w-full px-4 py-2.5 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                                   {{ $errors->has('kode_toko') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                        <option value="">-- Pilih Toko --</option>
                        @foreach ($tokoList as $toko)
                            <option value="{{ $toko->kode_toko_baru }}"
                                {{ old('kode_toko', $transaksi->kode_toko) == $toko->kode_toko_baru ? 'selected' : '' }}>
                                {{ $toko->kode_toko_baru }}
                                @if ($toko->kode_toko_lama && $toko->kode_toko_lama !== $toko->kode_toko_baru)
                                    (lama: {{ $toko->kode_toko_lama }})
                                @endif
                            </option>
                        @endforeach
                    </select>
                    @error('kode_toko') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nominal Transaksi <span class="text-red-500">*</span></label>
                    <input type="number" name="nominal_transaksi" value="{{ old('nominal_transaksi', $transaksi->nominal_transaksi) }}" step="0.01" min="0" required
                           class="w-full px-4 py-2.5 rounded-lg border text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                                  {{ $errors->has('nominal_transaksi') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                    @error('nominal_transaksi') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors">Simpan Perubahan</button>
                    <a href="{{ route('transaksi-toko.index') }}" class="px-5 py-2.5 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:border-gray-400 transition-colors">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
