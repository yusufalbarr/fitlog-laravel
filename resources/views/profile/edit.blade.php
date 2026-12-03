<x-app-layout title="Profil">
    <div class="page-head">
        <div>
            <h1>Profil &amp; Pengaturan</h1>
            <p class="muted">Kelola informasi akun dan keamanan Anda.</p>
        </div>
    </div>

    <div class="max-w-3xl">
        <div class="card">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="card">
            @include('profile.partials.update-password-form')
        </div>

        <div class="card !border-red-500/20">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
