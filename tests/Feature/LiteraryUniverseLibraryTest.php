<?php

use App\Models\Book;
use App\Models\LiteraryUniverse;
use App\Models\Shelf;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

it('no muestra libros de universo en la biblioteca del usuario', function () {
    $master = User::factory()->master()->create();
    $user = User::factory()->create();
    $shelf = Shelf::factory()->for($user)->create(['name' => 'En biblioteca', 'position' => 0]);
    $libraryBook = Book::factory()->for($user)->create([
        'shelf_id' => $shelf->id,
        'title' => 'Libro de biblioteca',
    ]);
    $universe = LiteraryUniverse::factory()->for($master)->create();
    $universeBook = Book::factory()->for($master)->universeOnly()->create([
        'title' => 'Libro de universo',
    ]);
    $universe->books()->attach($universeBook->id, ['reading_order' => 1]);

    $this->actingAs($user)
        ->get(route('library.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Library/Index')
            ->has('books', 1)
            ->where('books.0.id', $libraryBook->id)
            ->where('books.0.title', 'Libro de biblioteca'));
});

it('agrega un libro de universo a la biblioteca con el botón +', function () {
    Storage::fake('public');
    Storage::disk('public')->put('covers/universo.jpg', 'imagen');

    $master = User::factory()->master()->create();
    $user = User::factory()->create();
    $universe = LiteraryUniverse::factory()->for($master)->create();
    $book = Book::factory()->for($master)->universeOnly()->create([
        'title' => 'Alas de Sangre',
        'author' => 'Rebecca Yarros',
        'isbn' => '9788408290000',
        'publisher' => 'Planeta',
        'published_year' => 2023,
        'cover_path' => 'covers/universo.jpg',
    ]);
    $universe->books()->attach($book->id, ['reading_order' => 1]);

    $this->actingAs($user)
        ->post(route('literary-universes.books.add-to-library', [$universe, $book]))
        ->assertRedirect()
        ->assertSessionHas('success', __('ui.universe_added_to_library'));

    $user->refresh();
    $shelf = $user->shelves()->orderBy('position')->firstOrFail();
    $copy = $user->libraryBooks()->where('source_book_id', $book->id)->firstOrFail();

    expect($shelf->name)->toBe('En biblioteca')
        ->and($copy->shelf_id)->toBe($shelf->id)
        ->and($copy->title)->toBe('Alas de Sangre')
        ->and($copy->author)->toBe('Rebecca Yarros')
        ->and($copy->isbn)->toBe('9788408290000')
        ->and($copy->is_universe_only)->toBeFalse()
        ->and($copy->cover_path)->not->toBe('covers/universo.jpg');

    Storage::disk('public')->assertExists($copy->cover_path);

    expect($book->fresh()->shelf_id)->toBeNull()
        ->and($book->fresh()->is_universe_only)->toBeTrue();
});

it('no duplica un libro de universo que ya está en la biblioteca', function () {
    Storage::fake('public');

    $master = User::factory()->master()->create();
    $user = User::factory()->create();
    $shelf = Shelf::factory()->for($user)->create(['name' => 'En biblioteca', 'position' => 0]);
    $universe = LiteraryUniverse::factory()->for($master)->create();
    $book = Book::factory()->for($master)->universeOnly()->create([
        'title' => 'Alas de Hierro',
        'author' => 'Rebecca Yarros',
        'isbn' => '9788408290017',
    ]);
    $universe->books()->attach($book->id, ['reading_order' => 1]);

    Book::factory()->for($user)->create([
        'shelf_id' => $shelf->id,
        'title' => 'Alas de Hierro',
        'author' => 'Rebecca Yarros',
        'isbn' => '9788408290017',
    ]);

    $this->actingAs($user)
        ->post(route('literary-universes.books.add-to-library', [$universe, $book]))
        ->assertRedirect()
        ->assertSessionHas('success', __('ui.universe_already_in_library'));

    expect($user->fresh()->libraryBooks()->count())->toBe(1);
});

it('marca en la lista del universo si el usuario ya tiene el libro', function () {
    $master = User::factory()->master()->create();
    $user = User::factory()->create();
    $shelf = Shelf::factory()->for($user)->create(['name' => 'En biblioteca', 'position' => 0]);
    $universe = LiteraryUniverse::factory()->for($master)->create();
    $owned = Book::factory()->for($master)->universeOnly()->create(['isbn' => '111']);
    $missing = Book::factory()->for($master)->universeOnly()->create(['isbn' => '222']);
    $universe->books()->attach($owned->id, ['reading_order' => 1]);
    $universe->books()->attach($missing->id, ['reading_order' => 2]);

    Book::factory()->for($user)->create([
        'shelf_id' => $shelf->id,
        'isbn' => '111',
    ]);

    $this->actingAs($user)
        ->get(route('literary-universes.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('universes.0.books.0.in_library', true)
            ->where('universes.0.books.1.in_library', false));
});

it('permite a cualquier usuario ver las portadas de los libros de universo', function () {
    Storage::fake('public');
    Storage::disk('public')->put('covers/universo.jpg', 'imagen');
    Storage::disk('public')->put('covers/biblioteca.jpg', 'imagen');

    $master = User::factory()->master()->create();
    $user = User::factory()->create();
    $universe = LiteraryUniverse::factory()->for($master)->create();
    $universeBook = Book::factory()->for($master)->universeOnly()->create([
        'cover_path' => 'covers/universo.jpg',
    ]);
    $privateBook = Book::factory()->for($master)->create([
        'cover_path' => 'covers/biblioteca.jpg',
    ]);
    $universe->books()->attach($universeBook->id, ['reading_order' => 1]);

    $this->actingAs($user)
        ->get(route('covers.show', $universeBook))
        ->assertOk();

    $this->actingAs($user)
        ->get(route('covers.show', $privateBook))
        ->assertForbidden();
});

it('no permite quitar libros de un universo a quien no es master', function () {
    $user = User::factory()->create();
    $master = User::factory()->master()->create();
    $universe = LiteraryUniverse::factory()->for($master)->create();
    $book = Book::factory()->for($master)->universeOnly()->create();
    $universe->books()->attach($book->id, ['reading_order' => 1]);

    $this->actingAs($user)
        ->delete(route('literary-universes.books.destroy', [$universe, $book]))
        ->assertForbidden();

    expect($universe->fresh()->books()->whereKey($book->id)->exists())->toBeTrue();
});

it('elimina los libros de universo huérfanos al borrar el universo', function () {
    Storage::fake('public');
    Storage::disk('public')->put('covers/huerfano.jpg', 'imagen');
    Storage::disk('public')->put('covers/compartido.jpg', 'imagen');

    $master = User::factory()->master()->create();
    $universe = LiteraryUniverse::factory()->for($master)->create();
    $other = LiteraryUniverse::factory()->for($master)->create();
    $orphan = Book::factory()->for($master)->universeOnly()->create([
        'cover_path' => 'covers/huerfano.jpg',
    ]);
    $shared = Book::factory()->for($master)->universeOnly()->create([
        'cover_path' => 'covers/compartido.jpg',
    ]);
    $universe->books()->attach($orphan->id, ['reading_order' => 1]);
    $universe->books()->attach($shared->id, ['reading_order' => 2]);
    $other->books()->attach($shared->id, ['reading_order' => 1]);

    $this->actingAs($master)
        ->delete(route('literary-universes.destroy', $universe))
        ->assertRedirect(route('literary-universes.index'));

    expect(Book::find($orphan->id))->toBeNull()
        ->and(Book::find($shared->id))->not->toBeNull();

    Storage::disk('public')->assertMissing('covers/huerfano.jpg');
    Storage::disk('public')->assertExists('covers/compartido.jpg');
});

it('elimina el libro de universo cuando deja de pertenecer a cualquier universo', function () {
    Storage::fake('public');
    Storage::disk('public')->put('covers/universo.jpg', 'imagen');

    $master = User::factory()->master()->create();
    $universe = LiteraryUniverse::factory()->for($master)->create();
    $book = Book::factory()->for($master)->universeOnly()->create([
        'cover_path' => 'covers/universo.jpg',
    ]);
    $universe->books()->attach($book->id, ['reading_order' => 1]);

    $this->actingAs($master)
        ->delete(route('literary-universes.books.destroy', [$universe, $book]))
        ->assertRedirect();

    expect(Book::find($book->id))->toBeNull();
    Storage::disk('public')->assertMissing('covers/universo.jpg');
});
