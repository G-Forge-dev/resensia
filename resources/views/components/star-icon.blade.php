@props([
    'filled' => true,
])

<svg {{ $attributes->class('size-4') }} viewBox="0 0 20 20" aria-hidden="true" fill="{{ $filled ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.3">
    <path d="M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.29 3.96a1 1 0 0 0 .95.69h4.16c.97 0 1.37 1.24.59 1.81l-3.37 2.44a1 1 0 0 0-.36 1.12l1.29 3.96c.3.92-.76 1.69-1.54 1.12l-3.37-2.45a1 1 0 0 0-1.18 0l-3.36 2.45c-.79.57-1.84-.2-1.54-1.12l1.28-3.96a1 1 0 0 0-.36-1.12L2.06 9.39c-.79-.57-.38-1.81.59-1.81h4.16a1 1 0 0 0 .95-.69l1.29-3.96Z" stroke-linejoin="round"/>
</svg>
