<x-app-layout title="Catat progres tubuh">
    <div class="page-head"><h1>Catat progres tubuh</h1></div>

    @include('body-progress._form', [
        'action' => route('body-progress.store'),
        'method' => 'POST',
        'submit' => 'Simpan',
    ])
</x-app-layout>
