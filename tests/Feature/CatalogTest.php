<?php

use App\Models\Book;
use Livewire\Livewire;

test('search is case-insensitive across title and author', function () {
    Book::factory()->create([
        'title' => 'Bumi Manusia',
        'slug' => 'bumi-manusia',
        'author' => 'Pramoedya Ananta Toer',
    ]);

    Book::factory()->create([
        'title' => 'Laskar Pelangi',
        'slug' => 'laskar-pelangi',
        'author' => 'Andrea Hirata',
    ]);

    Livewire::test('pages::home')
        ->set('search', 'BUMI')
        ->assertSee('Bumi Manusia')
        ->assertSee('1 buku');

    Livewire::test('pages::home')
        ->set('search', 'pramoedya')
        ->assertSee('Bumi Manusia')
        ->assertSee('1 buku');
});
