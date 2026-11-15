<x-guest-layout>
    <div class="mb-4">
        <h1 class="text-lg font-medium text-gray-900">Masuk ke Pustaka</h1>
        <p class="mt-1 text-sm text-gray-600">Gunakan akun perpustakaan untuk melanjutkan.</p>
    </div>
    @if ($errors->any())
        <div class="mb-4 rounded-md bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>
    @endif
    @if (session('status'))
        <div class="mb-4 text-sm text-green-700">{{ session('status') }}</div>
    @endif
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div class="mt-4">
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div class="mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
            </label>
        </div>
        <div class="mt-4 flex items-center justify-end">
            <a class="text-sm text-gray-600 underline hover:text-gray-900" href="{{ route('register') }}">Belum punya akun?</a>
            <x-primary-button class="ms-3">Masuk</x-primary-button>
        </div>
    </form>
    <p class="mt-5 border-t border-gray-200 pt-4 text-center text-xs text-gray-500">Demo admin: admin@perpustakaan.test / password</p>
</x-guest-layout>
