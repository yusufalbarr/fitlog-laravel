<x-guest-layout title="Daftar">
    <div class="mb-6">
        <h1>Buat akun</h1>
        <p class="mt-1 text-sm text-zinc-400">Mulai catat latihan, progres, dan nutrisi Anda.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="field">
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="field">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="field">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <p class="hint mb-0">Minimal 8 karakter.</p>
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="field mb-6">
            <x-input-label for="password_confirmation" value="Konfirmasi password" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <x-primary-button class="w-full">Daftar</x-primary-button>
    </form>

    <p class="mb-0 mt-6 text-center text-sm text-zinc-400">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
    </p>
</x-guest-layout>
