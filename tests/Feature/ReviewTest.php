<?php

use App\Models\Book;
use App\Models\Review;
use App\Models\Shelf;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

function reviewShelf(User $user): Shelf
{
    return Shelf::factory()->for($user)->create(['position' => 0]);
}

it('publica una reseña con portada copiada desde un libro propio', function () {
    $user = User::factory()->create();
    $shelf = reviewShelf($user);
    $book = Book::factory()->for($user)->for($shelf)->create([
        'title' => 'Alas de sangre',
        'author' => 'Rebecca Yarros',
    ]);

    $this->actingAs($user)->post('/reviews', [
        'book_id' => $book->id,
        'rating' => 3.5,
        'body' => 'Me encantó, aunque el final fue apresurado.',
    ])->assertRedirect();

    $review = Review::sole();

    expect($review->user_id)->toBe($user->id)
        ->and($review->book_title)->toBe('Alas de sangre')
        ->and($review->rating)->toBe(3.5)
        ->and($review->cover_path)->toBeNull();
});

it('rechaza reseñar un libro ajeno', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $book = Book::factory()->for($other)->for(reviewShelf($other))->create();

    $this->actingAs($user)->post('/reviews', [
        'book_id' => $book->id,
        'rating' => 4,
        'body' => 'Reseña ajena.',
    ])->assertStatus(404);

    expect(Review::count())->toBe(0);
});

it('acepta solo puntuaciones de 1 a 5 en pasos de 0.5', function (float $rating, bool $valid) {
    $user = User::factory()->create();
    $book = Book::factory()->for($user)->for(reviewShelf($user))->create();

    $response = $this->actingAs($user)->post('/reviews', [
        'book_id' => $book->id,
        'rating' => $rating,
        'body' => 'Una reseña cualquiera.',
    ]);

    if ($valid) {
        $response->assertSessionHasNoErrors();
    } else {
        $response->assertSessionHasErrors('rating');
    }
})->with([
    [1.0, true],
    [3.8, true],
    [3.3, true],
    [5.0, true],
    [0.5, false],
    [5.5, false],
    [3.25, false],
]);

it('impide dos reseñas del mismo usuario para el mismo libro', function () {
    $user = User::factory()->create();
    $book = Book::factory()->for($user)->for(reviewShelf($user))->create();

    $this->actingAs($user)->post('/reviews', [
        'book_id' => $book->id, 'rating' => 4, 'body' => 'Primera.',
    ])->assertRedirect();

    $this->actingAs($user)->post('/reviews', [
        'book_id' => $book->id, 'rating' => 5, 'body' => 'Segunda.',
    ])->assertSessionHasErrors('book_id');

    expect(Review::count())->toBe(1);
});

it('muestra todas las reseñas a otras usuarias autenticadas', function () {
    $author = User::factory()->create(['nickname' => 'Lectora']);
    $reader = User::factory()->create();
    $book = Book::factory()->for($author)->for(reviewShelf($author))->create(['title' => 'Libro compartido']);
    Review::factory()->for($author)->for($book)->create([
        'book_title' => 'Libro compartido',
        'book_genre' => null,
        'rating' => 4.5,
    ]);

    $this->actingAs($reader)->get('/reviews')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Reviews/Index')
            ->has('reviews', 1)
            ->where('reviews.0.book_genre', null)
            ->where('reviews.0.book_title', 'Libro compartido')
            ->where('reviews.0.author_name', 'Lectora')
            ->where('reviews.0.rating', 4.5));
});

it('solo permite editar y borrar la reseña propia', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $book = Book::factory()->for($owner)->for(reviewShelf($owner))->create();
    $review = Review::factory()->for($owner)->for($book)->create();

    $this->actingAs($other)->patch("/reviews/{$review->id}", [
        'book_id' => $review->book_id,
        'rating' => 5,
        'body' => 'Editada por otra.',
    ])->assertForbidden();

    $this->actingAs($other)->delete("/reviews/{$review->id}")->assertForbidden();

    $this->actingAs($owner)->patch("/reviews/{$review->id}", [
        'book_id' => $review->book_id,
        'rating' => 4.5,
        'body' => 'Editada por su autora.',
    ])->assertRedirect();

    expect($review->fresh()->rating)->toBe(4.5);

    $this->actingAs($owner)->delete("/reviews/{$review->id}")->assertRedirect();

    expect(Review::count())->toBe(0);
});

it('conserva la reseña aunque se borre el libro', function () {
    $user = User::factory()->create();
    $book = Book::factory()->for($user)->for(reviewShelf($user))->create();
    Review::factory()->for($user)->for($book)->create(['book_title' => 'Libro borrado']);

    $book->delete();

    expect(Review::sole()->book_id)->toBeNull()
        ->and(Review::sole()->book_title)->toBe('Libro borrado');
});

it('copia el género del libro al publicar la reseña', function () {
    $user = User::factory()->create();
    $shelf = reviewShelf($user);
    $book = Book::factory()->for($user)->for($shelf)->create(['genre' => 'misterio']);

    $this->actingAs($user)->post('/reviews', [
        'book_id' => $book->id,
        'rating' => 4,
        'body' => 'Buena lectura.',
    ])->assertRedirect();

    expect(Review::sole()->book_genre)->toBe('misterio');
});

it('filtra reseñas por género', function () {
    $user = User::factory()->create();
    $shelf = reviewShelf($user);
    $a = Book::factory()->for($user)->for($shelf)->create(['title' => 'A', 'genre' => 'fantasia']);
    $b = Book::factory()->for($user)->for($shelf)->create(['title' => 'B', 'genre' => 'terror']);
    Review::factory()->for($user)->for($a)->create(['book_title' => 'A', 'book_genre' => 'fantasia']);
    Review::factory()->for($user)->for($b)->create(['book_title' => 'B', 'book_genre' => 'terror']);

    $this->actingAs($user)->get('/reviews?genre=fantasia')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('reviews', 1)
            ->where('reviews.0.book_title', 'A'));
});

it('filtra el feed por pestaña', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $shelf = reviewShelf($user);
    $mine = Book::factory()->for($user)->for($shelf)->create(['title' => 'Mío']);
    $theirs = Book::factory()->for($other)->for(reviewShelf($other))->create(['title' => 'Suyo']);
    Review::factory()->for($user)->for($mine)->create(['book_title' => 'Mío']);
    Review::factory()->for($other)->for($theirs)->create(['book_title' => 'Suyo']);

    $this->actingAs($user)->get('/reviews?tab=mine')->assertOk()
        ->assertInertia(fn (Assert $page) => $page->has('reviews', 1)->where('reviews.0.book_title', 'Mío'));

    $this->actingAs($user)->get('/reviews?tab=community')->assertOk()
        ->assertInertia(fn (Assert $page) => $page->has('reviews', 1)->where('reviews.0.book_title', 'Suyo'));
});

it('entrega datos derivados para el panel lateral', function () {
    $user = User::factory()->create(['nickname' => 'Lectora']);
    $book = Book::factory()->for($user)->for(reviewShelf($user))->create(['title' => 'Compartido']);
    Review::factory()->for($user)->for($book)->create(['rating' => 4.5, 'book_title' => 'Compartido']);

    $this->actingAs($user)->get('/reviews')->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Reviews/Index')
            ->has('sidebar.active_readers', 1)
            ->has('sidebar.trending', 1)
            ->has('sidebar.activity', 1));
});
