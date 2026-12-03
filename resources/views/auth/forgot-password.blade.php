<x-guest-layout title="Lupa password">
    <div class="mb-6">
        <h1>Lupa password?</h1>
        <p class="mt-1 text-sm text-zinc-400">Masukkan email Anda dan kami kirimkan tautan untuk membuat password baru.</p>
    </div>

    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="field mb-6">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <x-primary-button class="w-full">Kirim tautan reset</x-primary-button>
    </form>

    <p class="mb-0 mt-6 text-center text-sm text-zinc-400">
        <a href="{{ route('login') }}">&larr; Kembali ke halaman masuk</a>
    </p>
</x-guest-layout>
