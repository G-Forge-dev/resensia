@props([
    'book',
])

@php
    $src = $book->cover_mime
        ? route('books.cover', $book)
        : asset('images/cover-placeholder.svg');
@endphp

<img
    src="{{ $src }}"
    alt="Sampul {{ $book->title }}"
    loading="lazy"
    {{ $attributes }}
>
