<?php

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;

test('non-admins cannot access the admin panel', function () {
    $member = User::factory()->create();

    $this->actingAs($member)->get(route('admin'))->assertForbidden();
});

test('admins can access the admin panel', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get(route('admin'))->assertOk();
});

test('admins can create, update, and delete books', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.books')
        ->call('openCreate')
        ->set('title', 'Buku Baru')
        ->set('author', 'Penulis Baru')
        ->set('synopsis', 'Sinopsis yang cukup panjang untuk lolos validasi.')
        ->set('published_year', '2024')
        ->set('cover', UploadedFile::fake()->image('cover.jpg', 600, 900))
        ->call('save')
        ->assertHasNoErrors();

    $book = Book::where('title', 'Buku Baru')->firstOrFail();

    expect($book->slug)->toBe('buku-baru')
        ->and($book->cover_mime)->toBe('image/jpeg')
        ->and($book->cover_blob)->not->toBeNull();

    Review::factory()->for($book)->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.books')
        ->call('openEdit', $book->id)
        ->set('title', 'Buku Diperbarui')
        ->call('save')
        ->assertHasNoErrors();

    expect($book->fresh()->title)->toBe('Buku Diperbarui')
        ->and($book->fresh()->slug)->toBe('buku-baru')
        ->and($book->fresh()->cover_mime)->toBe('image/jpeg');

    Livewire::actingAs($admin)
        ->test('pages::admin.books')
        ->call('confirmDelete', $book->id)
        ->call('deleteBook');

    expect(Book::find($book->id))->toBeNull()
        ->and(Review::where('book_id', $book->id)->exists())->toBeFalse();
});

test('cover uploads must be images under two megabytes', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test('pages::admin.books')
        ->call('openCreate')
        ->set('title', 'Buku dengan Sampul Salah')
        ->set('author', 'Penulis')
        ->set('synopsis', 'Sinopsis yang cukup panjang untuk lolos validasi.')
        ->set('cover', UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'))
        ->call('save')
        ->assertHasErrors('cover');

    Livewire::actingAs($admin)
        ->test('pages::admin.books')
        ->call('openCreate')
        ->set('title', 'Buku dengan Sampul Besar')
        ->set('author', 'Penulis')
        ->set('synopsis', 'Sinopsis yang cukup panjang untuk lolos validasi.')
        ->set('cover', UploadedFile::fake()->image('besar.jpg')->size(3000))
        ->call('save')
        ->assertHasErrors('cover');
});
