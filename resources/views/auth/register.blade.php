<x-guest-layout>
    <x-slot name="title">Daftar &mdash; {{ config('app.name') }}</x-slot>

    <div class="mb-7">
        <h2 class="text-2xl font-bold text-gray-900">Buat akun baru</h2>
        <p class="text-gray-500 text-sm mt-1">Mulai kelola toko dan penjualan Anda</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                   required autofocus autocomplete="name"
                   class="w-full px-4 py-2.5 rounded-lg border text-gray-900 text-sm transition-colors
                          focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent
                          {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
            @error('name')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   required autocomplete="username"
                   class="w-full px-4 py-2.5 rounded-lg border text-gray-900 text-sm transition-colors
                          focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent
                          {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
            @error('email')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
            <input id="password" type="password" name="password"
                   required autocomplete="new-password"
                   class="w-full px-4 py-2.5 rounded-lg border text-gray-900 text-sm transition-colors
                          focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent
                          {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
            <p class="mt-1.5 text-xs text-gray-400">Minimal 8 karakter</p>
            @error('password')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">
                Konfirmasi Password
            </label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   required autocomplete="new-password"
                   class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-gray-900 text-sm transition-colors
                          focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold
                       py-2.5 px-4 rounded-lg text-sm transition-colors shadow-sm shadow-blue-600/20">
            Buat Akun
        </button>
    </form>

    <p class="text-center text-gray-500 text-sm mt-6">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-medium">
            Masuk di sini
        </a>
    </p>

</x-guest-layout>
