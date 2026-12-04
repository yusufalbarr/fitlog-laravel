@props(['exercise'])

{{-- Thumbnail gerakan. Ikon di belakang tampil bila gambar tidak ada atau gagal dimuat. --}}
<div {{ $attributes->merge(['class' => 'relative grid h-14 w-14 shrink-0 place-items-center overflow-hidden rounded-xl border border-white/10 bg-white/5 text-zinc-600']) }}>
    <x-icon name="activity" class="h-5 w-5" />
    @if ($exercise->imageUrl(0))
        <img src="{{ $exercise->imageUrl(0) }}" alt="{{ $exercise->name }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()">
    @endif
</div>
