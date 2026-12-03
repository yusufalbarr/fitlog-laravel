@switch($status)
    @case('completed')
        <span class="badge badge-green">Selesai</span>
        @break
    @case('in_progress')
        <span class="badge badge-amber">Berlangsung</span>
        @break
    @default
        <span class="badge">Direncanakan</span>
@endswitch
