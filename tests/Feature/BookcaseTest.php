<?php

use App\Models\Book;
use App\Models\Decoration;
use App\Models\Shelf;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->shelf = Shelf::factory()->for($this->user)->create();
    $this->actingAs($this->user);
});

it('reordena decoraciones colocadas sin incluir filas de inventario', function () {
    $placed = Decoration::factory()->for($this->user)->for($this->shelf)->create([
        'band' => 0,
        'scale' => 1.2,
    ]);
    $inventory = Decoration::factory()->for($this->user)->create([
        'shelf_id' => null,
        'band' => 3,
        'scale' => 1.4,
    ]);

    $this->patch(route('bookcase.sequence'), [
        'items' => [[
            'type' => 'decoration',
            'id' => $placed->id,
            'band' => 0,
            'position' => 0,
        ]],
    ])->assertRedirect()
        ->assertSessionHasNoErrors();

    expect($placed->fresh()->shelf_id)->toBe($this->shelf->id)
        ->and($inventory->fresh()->shelf_id)->toBeNull()
        ->and($inventory->fresh()->band)->toBe(3)
        ->and($inventory->fresh()->scale)->toBe(1.4);
});

it('persiste libros y decoraciones en una única secuencia ordenada', function () {
    $books = collect(range(0, 2))->map(fn (int $index) => Book::factory()
        ->for($this->user)
        ->for($this->shelf)
        ->create([
            'title' => "Secuencia {$index}",
            'band' => 0,
            'band_position' => $index,
        ]));
    $decoration = Decoration::factory()->for($this->user)->for($this->shelf)->create([
        'kind' => 'brujula',
        'band' => 0,
        'after_book_id' => $books[2]->id,
        'sort' => 0,
    ]);

    $this->patch(route('bookcase.sequence'), [
        'items' => [
            ['type' => 'book', 'id' => $books[0]->id, 'band' => 0, 'position' => 0],
            ['type' => 'decoration', 'id' => $decoration->id, 'band' => 0, 'position' => 1],
            ['type' => 'book', 'id' => $books[1]->id, 'band' => 0, 'position' => 2],
            ['type' => 'book', 'id' => $books[2]->id, 'band' => 0, 'position' => 3],
        ],
    ])->assertRedirect();

    expect($books[0]->fresh()->band_position)->toBe(0)
        ->and($books[1]->fresh()->band_position)->toBe(1)
        ->and($books[2]->fresh()->band_position)->toBe(2)
        ->and($decoration->fresh()->band)->toBe(0)
        ->and($decoration->fresh()->after_book_id)->toBe($books[0]->id)
        ->and($decoration->fresh()->sort)->toBe(0)
        ->and($decoration->fresh()->shelf_id)->toBe($this->shelf->id);
});

it('rechaza elementos ajenos en el orden mixto', function () {
    $foreignShelf = Shelf::factory()->for(User::factory())->create();
    $foreignBook = Book::factory()->for($foreignShelf->user)->for($foreignShelf)->create();

    $this->patch(route('bookcase.sequence'), [
        'items' => [
            ['type' => 'book', 'id' => $foreignBook->id, 'band' => 0, 'position' => 0],
        ],
    ])->assertNotFound();
});

it('mueve una decoración al seguir a un libro reordenado', function () {
    $books = collect(range(0, 2))->map(fn (int $index) => Book::factory()
        ->for($this->user)
        ->for($this->shelf)
        ->create([
            'title' => "Orden mixto {$index}",
            'band' => 0,
            'band_position' => $index,
            'position' => $index,
        ]));
    $decoration = Decoration::factory()->for($this->user)->for($this->shelf)->create([
        'kind' => 'brujula',
        'band' => 0,
        'after_book_id' => $books[0]->id,
        'sort' => 0,
    ]);

    $this->patch(route('bookcase.sequence'), [
        'items' => [
            ['type' => 'book', 'id' => $books[0]->id, 'band' => 0, 'position' => 0],
            ['type' => 'book', 'id' => $books[1]->id, 'band' => 0, 'position' => 1],
            ['type' => 'decoration', 'id' => $decoration->id, 'band' => 0, 'position' => 2],
            ['type' => 'book', 'id' => $books[2]->id, 'band' => 0, 'position' => 3],
        ],
    ])->assertRedirect();

    expect($decoration->fresh()->after_book_id)->toBe($books[1]->id)
        ->and($decoration->fresh()->sort)->toBe(0)
        ->and($books[1]->fresh()->shelf_id)->toBe($this->shelf->id)
        ->and($books[1]->fresh()->position)->toBe(1);
});

it('mueve un libro a otra banda y empuja el sobrante a la siguiente', function () {
    $books = collect(range(0, 5))->map(fn (int $index) => Book::factory()
        ->for($this->user)
        ->for($this->shelf)
        ->create([
            'title' => "Libro {$index}",
            'band' => $index < 5 ? 0 : 1,
            'band_position' => $index < 5 ? $index : 0,
        ]));

    $this->patch(route('bookcase.move'), [
        'book_id' => $books[5]->id,
        'band' => 0,
        'position' => 0,
    ])->assertRedirect();

    expect($books[5]->fresh()->band)->toBe(0)
        ->and($books[5]->fresh()->band_position)->toBe(0)
        ->and($books[0]->fresh()->band)->toBe(0)
        ->and($books[0]->fresh()->band_position)->toBe(1)
        ->and($books[4]->fresh()->band)->toBe(1)
        ->and($books[4]->fresh()->band_position)->toBe(0);
});

it('encadena la cascada por varias bandas', function () {
    $books = collect(range(0, 10))->map(fn (int $index) => Book::factory()
        ->for($this->user)
        ->for($this->shelf)
        ->create([
            'title' => "Libro {$index}",
            'band' => intdiv($index, 5),
            'band_position' => $index % 5,
        ]));

    $this->patch(route('bookcase.move'), [
        'book_id' => $books[10]->id,
        'band' => 0,
        'position' => 0,
    ])->assertRedirect();

    expect($books[10]->fresh()->band)->toBe(0)
        ->and($books[4]->fresh()->band)->toBe(1)
        ->and($books[4]->fresh()->band_position)->toBe(0)
        ->and($books[9]->fresh()->band)->toBe(2)
        ->and($books[9]->fresh()->band_position)->toBe(0);
});

it('al soltar al final de una banda llena baja el último libro anterior', function () {
    $books = collect(range(0, 5))->map(fn (int $index) => Book::factory()
        ->for($this->user)
        ->for($this->shelf)
        ->create([
            'title' => "Libro {$index}",
            'band' => $index < 5 ? 0 : 1,
            'band_position' => $index < 5 ? $index : 0,
        ]));

    $this->patch(route('bookcase.move'), [
        'book_id' => $books[5]->id,
        'band' => 0,
        'position' => 5,
    ])->assertRedirect();

    expect($books[5]->fresh()->band)->toBe(0)
        ->and($books[5]->fresh()->band_position)->toBe(4)
        ->and($books[4]->fresh()->band)->toBe(1)
        ->and($books[4]->fresh()->band_position)->toBe(0);
});

it('deja menos libros en la banda de origen sin subir los de la siguiente', function () {
    $first = Book::factory()->for($this->user)->for($this->shelf)
        ->create(['band' => 0, 'band_position' => 0, 'title' => 'A']);
    $second = Book::factory()->for($this->user)->for($this->shelf)
        ->create(['band' => 0, 'band_position' => 1, 'title' => 'B']);
    $third = Book::factory()->for($this->user)->for($this->shelf)
        ->create(['band' => 0, 'band_position' => 2, 'title' => 'C']);
    $other = Book::factory()->for($this->user)->for($this->shelf)
        ->create(['band' => 1, 'band_position' => 0, 'title' => 'D']);

    $this->patch(route('bookcase.move'), [
        'book_id' => $first->id,
        'band' => 1,
        'position' => 0,
    ])->assertRedirect();

    expect($second->fresh()->band)->toBe(0)
        ->and($second->fresh()->band_position)->toBe(0)
        ->and($third->fresh()->band)->toBe(0)
        ->and($third->fresh()->band_position)->toBe(1)
        ->and($first->fresh()->band)->toBe(1)
        ->and($other->fresh()->band)->toBe(1)
        ->and($other->fresh()->band_position)->toBe(1);
});

it('no permite mover un libro ajeno de banda', function () {
    $foreign = Book::factory()->for(User::factory())->create();

    $this->patch(route('bookcase.move'), [
        'book_id' => $foreign->id,
        'band' => 0,
        'position' => 0,
    ])->assertNotFound();
});
