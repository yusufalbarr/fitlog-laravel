<section>
    <header class="mb-5">
        <h2>Informasi akun</h2>
        <p class="mb-0 mt-1 text-sm text-zinc-400">Perbarui nama dan alamat email akun Anda.</p>
    </header>

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')

        <div class="form-row">
            <div class="field">
                <x-input-label for="name" value="Nama" />
                <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" />
            </div>

            <div class="field">
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" />
            </div>
        </div>

        <x-primary-button>Simpan</x-primary-button>
    </form>
</section>
