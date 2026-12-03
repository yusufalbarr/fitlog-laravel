@props(['name', 'show' => false, 'maxWidth' => 'lg'])

@php
    $maxWidth = [
        'sm' => 'sm:max-w-sm',
        'md' => 'sm:max-w-md',
        'lg' => 'sm:max-w-lg',
        'xl' => 'sm:max-w-xl',
        '2xl' => 'sm:max-w-2xl',
    ][$maxWidth];
@endphp

<div
    x-data="{ show: @js($show) }"
    x-init="$watch('show', value => document.body.classList.toggle('overflow-y-hidden', value))"
    x-on:open-modal.window="$event.detail == '{{ $name }}' ? show = true : null"
    x-on:close-modal.window="$event.detail == '{{ $name }}' ? show = false : null"
    x-on:keydown.escape.window="show = false"
    x-show="show"
    x-cloak
    class="fixed inset-0 z-[60] overflow-y-auto px-4 py-6 sm:px-0"
    style="display: none;"
>
    <div x-show="show" x-transition.opacity class="fixed inset-0 bg-black/70 backdrop-blur-sm" x-on:click="show = false"></div>

    <div
        x-show="show"
        x-transition
        class="relative mx-auto mt-16 w-full overflow-hidden rounded-2xl border border-white/10 bg-zinc-900 shadow-2xl shadow-black/50 sm:w-full {{ $maxWidth }}"
    >
        {{ $slot }}
    </div>
</div>
