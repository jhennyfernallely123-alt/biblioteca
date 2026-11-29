<?php

use App\Models\Book;
use App\Models\CatalogBook;
use App\Models\Shelf;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

it('crea un libro manual en una estanterÃ­a propia', function () {
    $shelf = Shelf::factory()->for($this->user)->create();

    $this->post(route('books.store'), [
        'title' => 'Cien aÃ±os de soledad',
        'author' => 'Gabriel GarcÃ­a MÃ¡rquez',
        'shelf_id' => $shelf->id,
        'rating' => 5,
        'notes' => 'Una relectura pendiente.',
    ])->assertRedirect();

    expect($this->user->books()->where('title', 'Cien aÃ±os de soledad')->exists())->toBeTrue();
});

it('guarda las páginas totales al crear y editar un libro', function () {
    $shelf = Shelf::factory()->for($this->user)->create();

    $this->post(route('books.store'), [
        'title' => 'Con páginas',
        'shelf_id' => $shelf->id,
        'total_pages' => 320,
    ])->assertRedirect();

    $book = Book::where('title', 'Con páginas')->firstOrFail();

    expect($book->total_pages)->toBe(320);

    $this->patch(route('books.update', $book), [
        'title' => 'Con páginas',
        'total_pages' => 400,
    ])->assertRedirect();

    expect($book->fresh()->total_pages)->toBe(400);
});

it('redirige a la pagina de estanterias al crear un libro', function () {
    $shelf = Shelf::factory()->for($this->user)->create();

    $this->post(route('books.store'), [
        'title' => 'Nuevo libro',
        'shelf_id' => $shelf->id,
    ])->assertRedirect(route('shelves.index'));
});

it('guarda las cinco valoraciones de un libro', function () {
    $shelf = Shelf::factory()->for($this->user)->create();

    $this->post(route('books.store'), [
        'title' => 'Picante y dulce',
        'shelf_id' => $shelf->id,
        'rating' => 4,
        'spice_rating' => 5,
        'heart_rating' => 2,
        'drop_rating' => 3,
        'crystal_rating' => 1,
    ])->assertRedirect();

    $book = Book::where('title', 'Picante y dulce')->firstOrFail();

    expect($book->rating)->toBe(4.0)
        ->and($book->spice_rating)->toBe(5.0)
        ->and($book->heart_rating)->toBe(2.0)
        ->and($book->drop_rating)->toBe(3.0)
        ->and($book->crystal_rating)->toBe(1.0);
});

it('rechaza valoraciones fuera de rango', function () {
    $shelf = Shelf::factory()->for($this->user)->create();

    $this->post(route('books.store'), [
        'title' => 'Fuera de rango',
        'shelf_id' => $shelf->id,
        'spice_rating' => 6,
        'heart_rating' => -1,
        'drop_rating' => 9,
        'crystal_rating' => -2,
    ])->assertSessionHasErrors([
        'spice_rating',
        'heart_rating',
        'drop_rating',
        'crystal_rating',
    ]);
});

it('actualiza las cinco valoraciones', function () {
    $book = Book::factory()->for($this->user)->create(['title' => 'Antes']);

    $this->patch(route('books.update', $book), [
        'title' => 'DespuÃ©s',
        'rating' => 1,
        'spice_rating' => 2,
        'heart_rating' => 3,
        'drop_rating' => 4,
        'crystal_rating' => 5,
    ])->assertRedirect();

    $book->refresh();

    expect($book->rating)->toBe(1.0)
        ->and($book->spice_rating)->toBe(2.0)
        ->and($book->heart_rating)->toBe(3.0)
        ->and($book->drop_rating)->toBe(4.0)
        ->and($book->crystal_rating)->toBe(5.0);
});

it('no permite guardar en una estanterÃ­a ajena', function () {
    $shelf = Shelf::factory()->for(User::factory())->create();

    $this->post(route('books.store'), [
        'title' => 'Intruso',
        'shelf_id' => $shelf->id,
    ])->assertForbidden();
});

it('mueve un libro a otra estanterÃ­a propia', function () {
    $from = Shelf::factory()->for($this->user)->create();
    $to = Shelf::factory()->for($this->user)->create();
    $book = Book::factory()->for($this->user)->for($from)->create();

    $this->patch(route('books.move', $book), ['shelf_id' => $to->id])
        ->assertRedirect();

    expect($book->fresh()->shelf_id)->toBe($to->id);
});

it('mueve un libro a otra estanterÃ­a en la posiciÃ³n indicada', function () {
    $from = Shelf::factory()->for($this->user)->create(['position' => 0]);
    $to = Shelf::factory()->for($this->user)->create(['position' => 1]);
    $first = Book::factory()->for($this->user)->for($to)->create(['title' => 'A', 'position' => 0]);
    $second = Book::factory()->for($this->user)->for($to)->create(['title' => 'B', 'position' => 1]);
    $book = Book::factory()->for($this->user)->for($from)->create(['title' => 'C', 'position' => 0]);

    $this->patch(route('books.move', $book), ['shelf_id' => $to->id, 'index' => 0])
        ->assertRedirect();

    expect($to->books()->pluck('id')->all())->toBe([$book->id, $first->id, $second->id]);
});

it('no permite mover un libro ajeno', function () {
    $book = Book::factory()->for(User::factory())->create();
    $shelf = Shelf::factory()->for($this->user)->create();

    $this->patch(route('books.move', $book), ['shelf_id' => $shelf->id])
        ->assertForbidden();
});

it('no permite mover un libro propio a una estanterÃ­a ajena', function () {
    $book = Book::factory()->for($this->user)->create();
    $shelf = Shelf::factory()->for(User::factory())->create();

    $this->patch(route('books.move', $book), ['shelf_id' => $shelf->id])
        ->assertForbidden();

    expect($book->fresh()->shelf_id)->not->toBe($shelf->id);
});

it('actualiza un libro propio', function () {
    $book = Book::factory()->for($this->user)->create(['title' => 'Viejo']);

    $this->patch(route('books.update', $book), [
        'title' => 'Nuevo',
        'rating' => 4,
    ])->assertRedirect();

    expect($book->fresh()->title)->toBe('Nuevo')
        ->and($book->fresh()->rating)->toBe(4.0);
});

it('muestra un aviso al actualizar un libro', function () {
    app()->setLocale('es');

    $book = Book::factory()->for($this->user)->create(['title' => 'Viejo']);

    $this->patch(route('books.update', $book), [
        'title' => 'Nuevo',
    ])->assertSessionHas('success', 'Libro actualizado.');

    expect($book->fresh()->title)->toBe('Nuevo');
});

it('elimina un libro propio', function () {
    $book = Book::factory()->for($this->user)->create();

    $this->delete(route('books.destroy', $book))->assertRedirect();

    expect(Book::find($book->id))->toBeNull();
});

it('redirige a la biblioteca al eliminar un libro desde su ficha', function () {
    $book = Book::factory()->for($this->user)->create();

    $this->from(route('books.edit', $book))
        ->delete(route('books.destroy', $book))
        ->assertRedirect(route('library.index'));

    expect(Book::find($book->id))->toBeNull();
});

it('ordena los libros por posiciÃ³n manual y usa el tÃ­tulo como desempate', function () {
    $shelf = Shelf::factory()->for($this->user)->create();

    Book::factory()->for($this->user)->for($shelf)->create([
        'title' => 'Alfa',
        'position' => 1,
    ]);
    Book::factory()->for($this->user)->for($shelf)->create([
        'title' => 'Zeta',
        'position' => 0,
    ]);

    expect($shelf->books()->pluck('title')->all())->toBe(['Zeta', 'Alfa']);
});

it('coloca un libro nuevo al final de su estanterÃ­a', function () {
    $shelf = Shelf::factory()->for($this->user)->create();
    Book::factory()->for($this->user)->for($shelf)->create(['position' => 0]);
    Book::factory()->for($this->user)->for($shelf)->create(['position' => 1]);

    $this->post(route('books.store'), [
        'title' => 'Nuevo',
        'shelf_id' => $shelf->id,
    ])->assertRedirect();

    expect($this->user->books()->where('title', 'Nuevo')->first()->position)->toBe(2);
});

it('coloca al final un libro movido a otra estanterÃ­a', function () {
    $from = Shelf::factory()->for($this->user)->create();
    $to = Shelf::factory()->for($this->user)->create();
    Book::factory()->for($this->user)->for($to)->create(['position' => 0]);
    $book = Book::factory()->for($this->user)->for($from)->create(['position' => 4]);

    $this->patch(route('books.move', $book), ['shelf_id' => $to->id])
        ->assertRedirect()
        ->assertSessionHas('success', __('ui.book_moved', ['shelf' => $to->name]));

    expect($book->fresh()->position)->toBe(1);
});

it('coloca al final un libro al cambiar de estanterÃ­a desde la ficha', function () {
    $from = Shelf::factory()->for($this->user)->create();
    $to = Shelf::factory()->for($this->user)->create();
    Book::factory()->for($this->user)->for($to)->create(['position' => 0]);
    $book = Book::factory()->for($this->user)->for($from)->create([
        'title' => 'Mudanza',
        'position' => 0,
    ]);

    $this->patch(route('books.update', $book), [
        'title' => 'Mudanza',
        'shelf_id' => $to->id,
    ])->assertRedirect();

    expect($book->fresh()->shelf_id)->toBe($to->id)
        ->and($book->fresh()->position)->toBe(1);
});

it('reordena los libros de una estanterÃ­a propia', function () {
    $shelf = Shelf::factory()->for($this->user)->create();
    $a = Book::factory()->for($this->user)->for($shelf)->create(['title' => 'A', 'position' => 0]);
    $b = Book::factory()->for($this->user)->for($shelf)->create(['title' => 'B', 'position' => 1]);
    $c = Book::factory()->for($this->user)->for($shelf)->create(['title' => 'C', 'position' => 2]);

    $this->patch(route('books.reorder'), [
        'shelf_id' => $shelf->id,
        'ids' => [$c->id, $a->id, $b->id],
    ])->assertRedirect();

    expect($shelf->books()->pluck('id')->all())->toBe([$c->id, $a->id, $b->id]);
});

it('no permite reordenar una estanterÃ­a ajena', function () {
    $shelf = Shelf::factory()->for(User::factory())->create();
    $book = Book::factory()->for($shelf->user)->for($shelf)->create();

    $this->patch(route('books.reorder'), [
        'shelf_id' => $shelf->id,
        'ids' => [$book->id],
    ])->assertForbidden();
});

it('rechaza una lista que no contiene todos los libros de la estanterÃ­a', function () {
    $shelf = Shelf::factory()->for($this->user)->create();
    $a = Book::factory()->for($this->user)->for($shelf)->create();
    Book::factory()->for($this->user)->for($shelf)->create();

    $this->patchJson(route('books.reorder'), [
        'shelf_id' => $shelf->id,
        'ids' => [$a->id],
    ])->assertStatus(422);
});

it('rechaza IDs repetidos al reordenar', function () {
    $shelf = Shelf::factory()->for($this->user)->create();
    $book = Book::factory()->for($this->user)->for($shelf)->create();

    $this->patch(route('books.reorder'), [
        'shelf_id' => $shelf->id,
        'ids' => [$book->id, $book->id],
    ])->assertSessionHasErrors('ids.1');
});

it('crea un libro con el modo de vista por defecto del perfil', function () {
    $this->user->update(['default_view_mode' => 'spines']);
    $shelf = Shelf::factory()->for($this->user)->create();

    $this->post(route('books.store'), [
        'title' => 'Lomo nuevo',
        'shelf_id' => $shelf->id,
    ])->assertRedirect();

    expect($this->user->books()->where('title', 'Lomo nuevo')->first()->view_mode)->toBe('spines');
});

it('cambia el modo de vista de un libro propio', function () {
    $book = Book::factory()->for($this->user)->create(['view_mode' => 'covers']);

    $this->patch(route('books.view-mode', $book), ['view_mode' => 'spines'])
        ->assertRedirect()
        ->assertSessionMissing('success');

    expect($book->fresh()->view_mode)->toBe('spines');

    $this->patch(route('books.view-mode', $book), ['view_mode' => 'covers'])
        ->assertRedirect()
        ->assertSessionMissing('success');

    expect($book->fresh()->view_mode)->toBe('covers');
});

it('no permite cambiar el modo de vista de un libro ajeno', function () {
    $book = Book::factory()->for(User::factory())->create();

    $this->patch(route('books.view-mode', $book), ['view_mode' => 'spines'])
        ->assertForbidden();
});

it('rechaza un modo de vista inválido', function () {
    $book = Book::factory()->for($this->user)->create();

    $this->patch(route('books.view-mode', $book), ['view_mode' => 'diagonal'])
        ->assertSessionHasErrors('view_mode');
});

it('copia la portada del catálogo al guardar un libro', function () {
    Storage::fake('public');

    $shelf = Shelf::factory()->for($this->user)->create();
    $catalogBook = CatalogBook::factory()->create(['cover_path' => 'covers/catalog.jpg']);
    Storage::disk('public')->put('covers/catalog.jpg', 'catalog-image');

    $this->post(route('books.store'), [
        'title' => 'Desde el catálogo',
        'shelf_id' => $shelf->id,
        'catalog_book_id' => $catalogBook->id,
    ])->assertRedirect();

    $book = Book::where('title', 'Desde el catálogo')->firstOrFail();

    expect($book->catalog_book_id)->toBe($catalogBook->id)
        ->and($book->cover_path)->not->toBeNull()
        ->and($book->cover_path)->not->toBe('covers/catalog.jpg');

    Storage::disk('public')->assertExists($book->cover_path);
});

it('da prioridad al archivo subido sobre la portada del catálogo', function () {
    Storage::fake('public');

    $shelf = Shelf::factory()->for($this->user)->create();
    $catalogBook = CatalogBook::factory()->create(['cover_path' => 'covers/catalog.jpg']);
    Storage::disk('public')->put('covers/catalog.jpg', 'catalog-image');

    $file = UploadedFile::fake()->createWithContent(
        'cover.png',
        base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==')
    );

    $this->post(route('books.store'), [
        'title' => 'Con archivo',
        'shelf_id' => $shelf->id,
        'catalog_book_id' => $catalogBook->id,
        'cover' => $file,
    ])->assertRedirect();

    $book = Book::where('title', 'Con archivo')->firstOrFail();

    expect($book->cover_path)->not->toBeNull()
        ->and($book->cover_path)->not->toBe('covers/catalog.jpg');

    Storage::disk('public')->assertExists($book->cover_path);
});

it('rechaza un catalog_book_id inexistente', function () {
    $shelf = Shelf::factory()->for($this->user)->create();

    $this->post(route('books.store'), [
        'title' => 'Sin catálogo',
        'shelf_id' => $shelf->id,
        'catalog_book_id' => 999999,
    ])->assertSessionHasErrors('catalog_book_id');

    expect($this->user->books()->count())->toBe(0);
});

it('no permite cambiar el vínculo al catálogo al editar un libro', function () {
    $catalogBook = CatalogBook::factory()->create();
    $otherCatalogBook = CatalogBook::factory()->create();
    $book = Book::factory()->for($this->user)->create([
        'catalog_book_id' => $catalogBook->id,
    ]);

    $this->patch(route('books.update', $book), [
        'title' => $book->title,
        'catalog_book_id' => $otherCatalogBook->id,
    ])->assertRedirect();

    expect($book->fresh()->catalog_book_id)->toBe($catalogBook->id);
});

it('guarda y valida el género de un libro', function () {
    $shelf = Shelf::factory()->for($this->user)->create();

    $this->post(route('books.store'), [
        'title' => 'Con género',
        'shelf_id' => $shelf->id,
        'genre' => 'fantasia',
    ])->assertRedirect();

    expect(Book::where('title', 'Con género')->firstOrFail()->genre)->toBe('fantasia');

    $this->post(route('books.store'), [
        'title' => 'Género inválido',
        'shelf_id' => $shelf->id,
        'genre' => 'inexistente',
    ])->assertSessionHasErrors('genre');
});

it('guarda valoraciones decimales al crear y editar un libro', function () {
    $shelf = Shelf::factory()->for($this->user)->create();

    $this->post(route('books.store'), [
        'title' => 'Decimales',
        'shelf_id' => $shelf->id,
        'rating' => 3.8,
        'spice_rating' => 2.5,
        'heart_rating' => 4.1,
        'drop_rating' => 1.2,
        'crystal_rating' => 5.0,
    ])->assertRedirect();

    $book = Book::where('title', 'Decimales')->firstOrFail();

    expect($book->rating)->toBe(3.8)
        ->and($book->spice_rating)->toBe(2.5)
        ->and($book->crystal_rating)->toBe(5.0);

    $this->patch(route('books.update', $book), [
        'title' => 'Decimales',
        'shelf_id' => $shelf->id,
        'rating' => 4.2,
        'spice_rating' => 3.3,
        'heart_rating' => 4.4,
        'drop_rating' => 2.2,
        'crystal_rating' => 1.1,
    ])->assertRedirect();

    expect($book->fresh()->rating)->toBe(4.2)
        ->and($book->fresh()->spice_rating)->toBe(3.3);
});

it('rechaza valoraciones con dos decimales', function () {
    $shelf = Shelf::factory()->for($this->user)->create();

    $this->post(route('books.store'), [
        'title' => 'Dos decimales',
        'shelf_id' => $shelf->id,
        'rating' => 3.85,
    ])->assertSessionHasErrors('rating');
});
