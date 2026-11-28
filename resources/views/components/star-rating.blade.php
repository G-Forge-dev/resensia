@props([
    'rating' => null,
    'count' => null,
])

@php
    $average = $rating === null ? null : (float) $rating;
@endphp

@if ($average === null || $count === 0)
    <span {{ $attributes->class('inline-flex font-mono text-[9px] uppercase leading-none tracking-[0.1em] text-muted') }}>
        Belum ada ulasan
    </span>
@else
    <span {{ $attributes->class('inline-flex -rotate-2 flex-col items-start border-2 border-stamp px-2 py-1 font-mono text-[10px] font-semibold leading-none tracking-[0.02em] text-stamp') }}>
        <span class="flex items-center gap-1">
            <x-star-icon class="size-3" />
            {{ number_format($average, 1, ',', '.') }}
        </span>

        @if ($count !== null)
            <span class="mt-1 text-[8px] font-medium uppercase tracking-[0.1em]">{{ $count }} ulasan</span>
        @endif
    </span>
@endif
