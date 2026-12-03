@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <strong>Ada yang perlu diperbaiki:</strong>
        <ul>
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
