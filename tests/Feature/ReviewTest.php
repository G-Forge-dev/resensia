<?php

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Livewire\Livewire;

test('guests are redirected to login when submitting a review', function () {
    $book = Book::factory()->create();

    Livewire::test('pages::books.show', ['book' => $book])
        ->set('rating', 5)
        ->set('body', 'Buku yang sangat menarik untuk dibaca.')
        ->call('submitReview')
        ->assertRedirect(route('login'));

    expect(Review::count())->toBe(0);
});

test('a member can only review a book once', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create();
    Review::factory()->for($book)->for($user)->create();

    Livewire::actingAs($user)
        ->test('pages::books.show', ['book' => $book])
        ->set('rating', 4)
        ->set('body', 'Pendapat kedua yang seharusnya tidak tersimpan.')
        ->call('submitReview')
        ->assertHasErrors('review');

    expect($book->reviews()->where('user_id', $user->id)->count())->toBe(1);
});

test('average rating and review count are shown correctly', function () {
    $book = Book::factory()->create();
    Review::factory()->for($book)->create(['rating' => 3]);
    Review::factory()->for($book)->create(['rating' => 5]);

    Livewire::test('pages::books.show', ['book' => $book])
        ->assertSee('4,0')
        ->assertSee('2 ulasan');
});
