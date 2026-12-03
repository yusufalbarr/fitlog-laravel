<section>
    <header class="mb-5">
        <h2>Ganti password</h2>
        <p class="mb-0 mt-1 text-sm text-zinc-400">Gunakan password yang panjang dan unik agar akun tetap aman.</p>
    </header>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="field">
                <x-input-label for="update_password_current_password" value="Password saat ini" />
                <x-text-input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" />
                <x-input-error :messages="$errors->updatePassword->get('current_password')" />
            </div>

            <div class="field">
                <x-input-label for="update_password_password" value="Password baru" />
                <x-text-input id="update_password_password" name="password" type="password" autocomplete="new-password" />
                <x-input-error :messages="$errors->updatePassword->get('password')" />
            </div>

            <div class="field">
                <x-input-label for="update_password_password_confirmation" value="Konfirmasi password baru" />
                <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
            </div>
        </div>

        <x-primary-button>Ganti password</x-primary-button>
    </form>
</section>
