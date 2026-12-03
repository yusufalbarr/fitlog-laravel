<section>
    <header class="mb-5">
        <h2 class="!text-red-300">Hapus akun</h2>
        <p class="mb-0 mt-1 text-sm text-zinc-400">
            Seluruh program, sesi, catatan tubuh, foto, dan nutrisi Anda akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.
        </p>
    </header>

    <x-danger-button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >Hapus akun</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" max-width="md">
        <form method="POST" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('DELETE')

            <h2>Yakin ingin menghapus akun?</h2>
            <p class="mt-2 text-sm text-zinc-400">
                Semua data akan terhapus permanen. Masukkan password Anda untuk mengonfirmasi.
            </p>

            <div class="field mt-5">
                <x-input-label for="delete_password" value="Password" />
                <x-text-input id="delete_password" name="password" type="password" placeholder="Password" />
                <x-input-error :messages="$errors->userDeletion->get('password')" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close-modal', 'confirm-user-deletion')">Batal</x-secondary-button>
                <x-danger-button>Hapus akun</x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
