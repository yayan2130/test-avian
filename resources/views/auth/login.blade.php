<x-guest-layout>
    <x-slot name="title">Masuk &mdash; {{ config('app.name') }}</x-slot>

    <div class="mb-7">
        <h2 class="text-2xl font-bold text-gray-900">Selamat datang kembali</h2>
        <p class="text-gray-500 text-sm mt-1">Masuk ke akun Anda untuk melanjutkan</p>
    </div>

    @if (session('status'))
        <div class="mb-5 p-3 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   required autofocus autocomplete="username"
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
                   required autocomplete="current-password"
                   class="w-full px-4 py-2.5 rounded-lg border text-gray-900 text-sm transition-colors
                          focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent
                          {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
            @error('password')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer select-none">
                <input type="checkbox" name="remember"
                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                Ingat saya
            </label>
        </div>

        <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold
                       py-2.5 px-4 rounded-lg text-sm transition-colors shadow-sm shadow-blue-600/20">
            Masuk
        </button>
    </form>

    <p class="text-center text-gray-500 text-sm mt-6">
        Belum punya akun?
        <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-medium">
            Daftar sekarang
        </a>
    </p>

</x-guest-layout>
