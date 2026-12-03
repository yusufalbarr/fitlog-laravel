<x-guest-layout title="Masuk">
    <div class="mb-6">
        <h1>Selamat datang kembali</h1>
        <p class="mt-1 text-sm text-zinc-400">Masuk untuk melanjutkan pencatatan latihan Anda.</p>
    </div>

    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="field">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="field">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="mb-6 flex items-center justify-between gap-3">
            <label for="remember_me" class="checkbox">
                <input id="remember_me" type="checkbox" name="remember" value="1">
                Ingat saya
            </label>
            <a href="{{ route('password.request') }}" class="text-sm">Lupa password?</a>
        </div>

        <x-primary-button class="w-full">Masuk</x-primary-button>
    </form>

    <p class="mb-0 mt-6 text-center text-sm text-zinc-400">
        Belum punya akun? <a href="{{ route('register') }}">Daftar gratis</a>
    </p>
</x-guest-layout>
