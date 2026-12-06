<?php

use App\Models\Book;
use App\Models\Decoration;
use App\Models\Shelf;
use App\Models\User;
use App\Services\DecorationSeasonService;
use Carbon\CarbonImmutable;
use Inertia\Middleware as InertiaMiddleware;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

afterEach(function () {
    CarbonImmutable::setTestNow();
});

it('conserva una decoración en inventario cuando se elimina su estantería', function () {
    $shelf = Shelf::factory()->for($this->user)->create();
    $decoration = Decoration::factory()->for($this->user)->for($shelf)->create([
        'kind' => 'lamp',
    ]);

    $shelf->delete();

    expect($decoration->fresh())->not->toBeNull()
        ->and($decoration->fresh()->shelf_id)->toBeNull();
});

it('devuelve una decoración colocada al inventario sin eliminarla', function () {
    $shelf = Shelf::factory()->for($this->user)->create();
    $decoration = Decoration::factory()->for($this->user)->for($shelf)->create([
        'kind' => 'lamp',
        'after_book_id' => null,
    ]);

    $this->patch(route('decorations.unplace', $decoration))->assertRedirect();

    expect($decoration->fresh()->shelf_id)->toBeNull()
        ->and($decoration->fresh()->kind)->toBe('lamp');
});

it('devuelve todas las decoraciones colocadas al inventario', function () {
    $shelf = Shelf::factory()->for($this->user)->create();
    $first = Decoration::factory()->for($this->user)->for($shelf)->create();
    $second = Decoration::factory()->for($this->user)->for($shelf)->create();
    $inventory = Decoration::factory()->for($this->user)->create(['shelf_id' => null]);

    $this->delete(route('decorations.clear'))->assertRedirect();

    expect($first->fresh()->shelf_id)->toBeNull()
        ->and($second->fresh()->shelf_id)->toBeNull()
        ->and($inventory->fresh()->shelf_id)->toBeNull()
        ->and($this->user->decorations()->count())->toBe(3);
});

it('envía al catálogo las piezas colocadas y las de inventario propias', function () {
    $shelf = Shelf::factory()->for($this->user)->create();
    $placed = Decoration::factory()->for($this->user)->for($shelf)->create();
    $inventory = Decoration::factory()->for($this->user)->create(['shelf_id' => null]);
    Decoration::factory()->for(User::factory())->create();

    $this->get(route('decorations.index'))
        ->assertInertia(fn ($page) => $page
            ->has('decorations', 2)
            ->where('decorations', fn ($decorations) => collect($decorations)
                ->pluck('id')
                ->sort()
                ->values()
                ->all() === collect([$placed->id, $inventory->id])->sort()->values()->all()));
});

it('envía a Biblioteca solo las decoraciones colocadas', function () {
    $shelf = Shelf::factory()->for($this->user)->create();
    $placed = Decoration::factory()->for($this->user)->for($shelf)->create();
    Decoration::factory()->for($this->user)->create(['shelf_id' => null]);

    $this->get(route('library.index'))
        ->assertInertia(fn ($page) => $page
            ->has('decorations', 1)
            ->where('decorations.0.id', $placed->id));
});

it('reutiliza una decoración estacional poseída fuera de temporada', function () {
    CarbonImmutable::setTestNow(CarbonImmutable::parse('2027-01-16 12:00:00', 'America/Bogota'));
    Shelf::factory()->for($this->user)->create();
    $decoration = Decoration::factory()->for($this->user)->create([
        'shelf_id' => null,
        'kind' => 'arbol_de_navidad',
        'color' => 'rose',
        'scale' => 1.4,
    ]);

    $this->post(route('decorations.store'), [
        'kind' => 'arbol_de_navidad',
        'color' => 'cream',
    ])->assertRedirect();

    expect($this->user->decorations()->where('kind', 'arbol_de_navidad')->count())->toBe(1)
        ->and($decoration->fresh()->shelf_id)->not->toBeNull()
        ->and($decoration->fresh()->color)->toBe('rose')
        ->and($decoration->fresh()->scale)->toBe(1.4);
});

it('no permite descolocar la decoración de otro usuario', function () {
    $foreign = User::factory()->create();
    $foreignShelf = Shelf::factory()->for($foreign)->create();
    $decoration = Decoration::factory()->for($foreign)->for($foreignShelf)->create();

    $this->patch(route('decorations.unplace', $decoration))->assertForbidden();
});

it('entrega solo temporadas activas también a la cuenta master', function () {
    CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-03 12:00:00', 'UTC'));
    $this->user->forceFill(['is_master' => true])->save();

    $this->get(route('decorations.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('activeSeasonKeys', ['christmas'])
            ->missing('previewSeasonKeys'));
});

it('calcula las fechas límite y los solapamientos usando America/Bogota', function () {
    $this->user->forceFill(['is_master' => true])->save();

    $cases = [
        ['2026-12-01 04:59:59', ['autumn']],
        ['2026-12-01 05:00:00', ['christmas']],
        ['2027-01-01 04:59:59', ['christmas']],
        ['2027-01-01 05:00:00', ['new_year']],
        ['2027-01-16 05:00:00', []],
        ['2027-04-25 18:00:00', ['spring', 'book_day']],
    ];

    foreach ($cases as [$instant, $expected]) {
        CarbonImmutable::setTestNow(CarbonImmutable::parse($instant, 'UTC'));

        $this->get(route('decorations.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->where('activeSeasonKeys', $expected));
    }
});

it('incluye los días inicial y final de cada temporada anual', function (string $instant, array $expected) {
    $active = app(DecorationSeasonService::class)
        ->activeKeys(CarbonImmutable::parse($instant, 'UTC'));

    expect($active)->toBe($expected);
})->with([
    ['2027-01-01 05:00:00', ['new_year']],
    ['2027-01-16 04:59:59', ['new_year']],
    ['2027-01-16 05:00:00', []],
    ['2027-02-01 05:00:00', ['valentine']],
    ['2027-02-15 04:59:59', ['valentine']],
    ['2027-02-15 05:00:00', []],
    ['2027-03-01 05:00:00', ['spring']],
    ['2027-06-01 04:59:59', ['spring']],
    ['2027-06-01 05:00:00', ['summer']],
    ['2027-09-01 04:59:59', ['summer']],
    ['2027-09-01 05:00:00', ['friendship']],
    ['2027-10-01 05:00:00', ['halloween']],
    ['2027-11-01 04:59:59', ['halloween']],
    ['2027-11-01 05:00:00', ['autumn']],
    ['2027-12-01 04:59:59', ['autumn']],
    ['2027-12-01 05:00:00', ['christmas']],
    ['2028-01-01 04:59:59', ['christmas']],
    ['2028-01-01 05:00:00', ['new_year']],
    ['2027-04-25 18:00:00', ['spring', 'book_day']],
]);

it('programa el refresco ligero en el siguiente límite de temporada de Bogotá', function () {
    $seasons = app(DecorationSeasonService::class);

    expect($seasons->secondsUntilNextChange(
        CarbonImmutable::parse('2027-01-01 04:59:59', 'UTC')
    ))->toBe(1);
});

it('mantiene todos los tipos estacionales dentro del catálogo permitido', function () {
    $seasons = app(DecorationSeasonService::class);

    expect(array_diff($seasons->seasonalKinds(), Decoration::KINDS))->toBe([]);
});

it('mantiene sincronizados los objetos de temporada de la vista y el servidor', function () {
    $source = file_get_contents(resource_path('js/decorationSeasons.js'));
    preg_match_all('/objects:\s*\[([\s\S]*?)\]/', $source, $blocks);
    $frontendKinds = [];

    foreach ($blocks[1] as $block) {
        preg_match_all("/'([a-z0-9_]+)'/", $block, $matches);
        $frontendKinds = array_merge($frontendKinds, $matches[1]);
    }

    expect(array_values(array_unique($frontendKinds)))
        ->toBe(app(DecorationSeasonService::class)->seasonalKinds());
});

it('rechaza una nueva decoración temporal fuera de su temporada', function () {
    CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-03 12:00:00', 'America/Bogota'));
    $this->user->forceFill(['is_master' => true])->save();
    Shelf::factory()->for($this->user)->create();

    $this->post(route('decorations.store'), ['kind' => 'calendario_de_ano_nuevo', 'color' => 'cream'])
        ->assertSessionHasErrors('kind');

    expect($this->user->decorations()->count())->toBe(0);
});

it('incluye el último segundo de Navidad y bloquea la obtención al comenzar Año Nuevo', function () {
    Shelf::factory()->for($this->user)->create();
    CarbonImmutable::setTestNow(CarbonImmutable::parse('2027-01-01 04:59:59', 'UTC'));

    $this->post(route('decorations.store'), ['kind' => 'arbol_de_navidad', 'color' => 'cream'])
        ->assertRedirect();

    CarbonImmutable::setTestNow(CarbonImmutable::parse('2027-01-01 05:00:00', 'UTC'));

    $this->post(route('decorations.store'), ['kind' => 'arbol_de_navidad', 'color' => 'cream'])
        ->assertSessionHasErrors('kind');

    expect($this->user->decorations()->where('kind', 'arbol_de_navidad')->count())->toBe(1);
});

it('conserva y sigue mostrando una decoración obtenida cuando su temporada termina', function () {
    CarbonImmutable::setTestNow(CarbonImmutable::parse('2027-01-16 12:00:00', 'America/Bogota'));
    $shelf = Shelf::factory()->for($this->user)->create();
    $decoration = Decoration::factory()->for($this->user)->for($shelf)->create([
        'kind' => 'arbol_de_navidad',
        'band' => 0,
        'after_book_id' => null,
    ]);

    $this->get(route('decorations.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('activeSeasonKeys', [])
            ->has('decorations', 1)
            ->where('decorations.0.id', $decoration->id));

    $this->get(route('library.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('decorations.0.id', $decoration->id));
});

it('guarda objetos con su estantería y su ancla', function () {
    $shelf = Shelf::factory()->for($this->user)->create();
    $book = Book::factory()->for($this->user)->for($shelf)->create();

    $decoration = $this->user->decorations()->create([
        'shelf_id' => $shelf->id,
        'kind' => 'cup',
        'color' => 'rose',
        'after_book_id' => $book->id,
        'sort' => 0,
    ]);

    expect($decoration->fresh()->kind)->toBe('cup')
        ->and($decoration->shelf->id)->toBe($shelf->id)
        ->and($decoration->afterBook->id)->toBe($book->id);
});

it('ordena los objetos de una estantería por sort y luego por id', function () {
    $shelf = Shelf::factory()->for($this->user)->create();

    $second = Decoration::factory()->for($this->user)->for($shelf)->create(['sort' => 1]);
    $first = Decoration::factory()->for($this->user)->for($shelf)->create(['sort' => 0]);

    expect($shelf->decorations()->pluck('id')->all())->toBe([$first->id, $second->id]);
});

it('devuelve los objetos al inventario al borrar la estantería', function () {
    $shelf = Shelf::factory()->for($this->user)->create();
    $decoration = Decoration::factory()->for($this->user)->for($shelf)->create();

    $shelf->delete();

    expect($decoration->fresh())->not->toBeNull()
        ->and($decoration->fresh()->shelf_id)->toBeNull();
});

it('deja sin ancla el objeto al borrar el libro', function () {
    $shelf = Shelf::factory()->for($this->user)->create();
    $book = Book::factory()->for($this->user)->for($shelf)->create();
    $decoration = Decoration::factory()->for($this->user)->for($shelf)->create([
        'after_book_id' => $book->id,
    ]);

    $book->delete();

    expect($decoration->fresh()->after_book_id)->toBeNull();
});

it('añade un objeto al final de la primera estantería', function () {
    $first = Shelf::factory()->for($this->user)->create(['name' => 'Primera', 'position' => 0]);
    Shelf::factory()->for($this->user)->create(['name' => 'Segunda', 'position' => 1]);
    $last = Book::factory()->for($this->user)->for($first)->create([
        'title' => 'Zeta',
        'position' => 1,
        'band' => 0,
        'band_position' => 1,
    ]);
    Book::factory()->for($this->user)->for($first)->create([
        'title' => 'Alfa',
        'position' => 0,
        'band' => 0,
        'band_position' => 0,
    ]);

    $this->post(route('decorations.store'), ['kind' => 'cup', 'color' => 'rose'])
        ->assertRedirect()
        ->assertSessionHas('success', __('ui.decoration_added', [
            'name' => __('ui.decoration_cup'),
            'shelf' => 'Primera',
        ]));

    $decoration = $this->user->decorations()->sole();

    expect($decoration->shelf_id)->toBe($first->id)
        ->and($decoration->after_book_id)->toBe($last->id)
        ->and($decoration->sort)->toBe(0)
        ->and($decoration->kind)->toBe('cup')
        ->and($decoration->color)->toBe('rose')
        ->and($decoration->band)->toBe(0)
        ->and($decoration->x)->toBe(50.0)
        ->and($decoration->scale)->toBe(1.0);
});

it('coloca una decoración en la última banda existente sin crear otra', function () {
    $shelf = Shelf::factory()->for($this->user)->create(['position' => 0]);
    Book::factory()->for($this->user)->for($shelf)->create(['band' => 0, 'band_position' => 0]);
    Book::factory()->for($this->user)->for($shelf)->create(['band' => 1, 'band_position' => 0]);

    $this->post(route('decorations.store'), ['kind' => 'lamp', 'color' => 'cream'])
        ->assertRedirect();

    $decoration = $this->user->decorations()->sole();

    expect($decoration->band)->toBe(1)
        ->and($decoration->scale)->toBe(1.0)
        ->and($this->user->books()->max('band'))->toBe(1);
});

it('ancla una decoración al último libro visible y no a libros fuera de estanterías', function () {
    $shelf = Shelf::factory()->for($this->user)->create(['position' => 0]);
    $visibleBook = Book::factory()->for($this->user)->for($shelf)->create([
        'band' => 0,
        'band_position' => 0,
    ]);
    Book::factory()->for($this->user)->create([
        'shelf_id' => null,
        'is_universe_only' => false,
        'band' => 4,
        'band_position' => 0,
    ]);

    $this->post(route('decorations.store'), ['kind' => 'brujula', 'color' => 'cream'])
        ->assertRedirect();

    expect($this->user->decorations()->sole()->after_book_id)->toBe($visibleBook->id)
        ->and($this->user->decorations()->sole()->band)->toBe(0);
});

it('añade una decoración después del último elemento incluso si la banda solo tiene decoraciones', function () {
    $shelf = Shelf::factory()->for($this->user)->create(['position' => 0]);
    Book::factory()->for($this->user)->for($shelf)->create([
        'band' => 0,
        'band_position' => 0,
    ]);
    $lastDecoration = Decoration::factory()->for($this->user)->for($shelf)->create([
        'kind' => 'candle',
        'band' => 1,
        'after_book_id' => null,
        'sort' => 0,
    ]);

    $this->post(route('decorations.store'), ['kind' => 'brujula', 'color' => 'cream'])
        ->assertRedirect();

    $newDecoration = $this->user->decorations()->where('kind', 'brujula')->sole();

    expect($newDecoration->band)->toBe(1)
        ->and($newDecoration->after_book_id)->toBeNull()
        ->and($newDecoration->sort)->toBe(1)
        ->and($lastDecoration->fresh()->sort)->toBe(0);
});

it('actualiza posición y escala sin tocar la estantería', function () {
    $shelf = Shelf::factory()->for($this->user)->create();
    $decoration = Decoration::factory()->for($this->user)->for($shelf)->create();

    $this->patch(route('decorations.update', $decoration), [
        'band' => 2,
        'x' => 41.5,
        'scale' => 1.35,
    ])->assertRedirect()
        ->assertSessionHas('success', __('ui.decoration_position_saved'));

    expect($decoration->fresh()->band)->toBe(2)
        ->and($decoration->fresh()->x)->toBe(41.5)
        ->and($decoration->fresh()->scale)->toBe(1.35)
        ->and($decoration->fresh()->shelf_id)->toBe($shelf->id);
});

it('guarda el ancla mixta y la escala en una sola petición', function () {
    $shelf = Shelf::factory()->for($this->user)->create();
    $book = Book::factory()->for($this->user)->for($shelf)->create(['position' => 0]);
    $decoration = Decoration::factory()->for($this->user)->for($shelf)->create([
        'after_book_id' => null,
        'sort' => 0,
    ]);

    $this->patch(route('decorations.update', $decoration), [
        'shelf_id' => $shelf->id,
        'after_book_id' => $book->id,
        'sort' => 0,
        'band' => 0,
        'scale' => 1.2,
    ])->assertRedirect();

    expect($decoration->fresh()->after_book_id)->toBe($book->id)
        ->and($decoration->fresh()->sort)->toBe(0)
        ->and($decoration->fresh()->band)->toBe(0)
        ->and($decoration->fresh()->scale)->toBe(1.2);
});

it('apila varios objetos en el mismo hueco', function () {
    $shelf = Shelf::factory()->for($this->user)->create(['position' => 0]);
    $book = Book::factory()->for($this->user)->for($shelf)->create(['position' => 0]);

    $this->post(route('decorations.store'), ['kind' => 'cup', 'color' => 'rose'])->assertRedirect();
    $this->post(route('decorations.store'), ['kind' => 'roses', 'color' => 'green'])->assertRedirect();

    expect($shelf->decorations()->pluck('sort')->all())->toBe([0, 1]);
});

it('rechaza un objeto o un color desconocido', function () {
    Shelf::factory()->for($this->user)->create();

    $this->post(route('decorations.store'), ['kind' => 'dragon', 'color' => 'rose'])
        ->assertSessionHasErrors('kind');

    $this->post(route('decorations.store'), ['kind' => 'cup', 'color' => 'neon'])
        ->assertSessionHasErrors('color');
});

it('mueve un objeto a otra estantería y lo ancla a un libro', function () {
    $from = Shelf::factory()->for($this->user)->create(['position' => 0]);
    $to = Shelf::factory()->for($this->user)->create(['name' => 'Destino', 'position' => 1]);
    $book = Book::factory()->for($this->user)->for($to)->create();
    $decoration = Decoration::factory()->for($this->user)->for($from)->create([
        'kind' => 'candle',
        'sort' => 0,
    ]);

    $this->patch(route('decorations.update', $decoration), [
        'shelf_id' => $to->id,
        'after_book_id' => $book->id,
        'sort' => 0,
    ])->assertRedirect()
        ->assertSessionHas('success', __('ui.decoration_moved', [
            'name' => __('ui.decoration_candle'),
            'shelf' => 'Destino',
        ]));

    expect($decoration->fresh()->shelf_id)->toBe($to->id)
        ->and($decoration->fresh()->after_book_id)->toBe($book->id)
        ->and($decoration->fresh()->sort)->toBe(0);
});

it('reordena los objetos del mismo hueco', function () {
    $shelf = Shelf::factory()->for($this->user)->create();
    $book = Book::factory()->for($this->user)->for($shelf)->create();
    $a = Decoration::factory()->for($this->user)->for($shelf)->create(['after_book_id' => $book->id, 'sort' => 0]);
    $b = Decoration::factory()->for($this->user)->for($shelf)->create(['after_book_id' => $book->id, 'sort' => 1]);
    $c = Decoration::factory()->for($this->user)->for($shelf)->create(['after_book_id' => $book->id, 'sort' => 2]);

    $this->patch(route('decorations.update', $c), [
        'shelf_id' => $shelf->id,
        'after_book_id' => $book->id,
        'sort' => 0,
    ])->assertRedirect();

    expect($shelf->decorations()->pluck('id')->all())->toBe([$c->id, $a->id, $b->id]);
});

it('no permite mover un objeto ajeno', function () {
    $decoration = Decoration::factory()->for(User::factory())->create();
    $shelf = Shelf::factory()->for($this->user)->create();

    $this->patch(route('decorations.update', $decoration), [
        'shelf_id' => $shelf->id,
        'after_book_id' => null,
        'sort' => 0,
    ])->assertForbidden();
});

it('rechaza un ancla que no está en la estantería destino', function () {
    $shelf = Shelf::factory()->for($this->user)->create();
    $other = Shelf::factory()->for($this->user)->create();
    $book = Book::factory()->for($this->user)->for($other)->create();
    $decoration = Decoration::factory()->for($this->user)->for($shelf)->create();

    $this->patch(route('decorations.update', $decoration), [
        'shelf_id' => $shelf->id,
        'after_book_id' => $book->id,
        'sort' => 0,
    ])->assertStatus(422);
});

it('rechaza una estantería ajena', function () {
    $decoration = Decoration::factory()->for($this->user)->create();
    $shelf = Shelf::factory()->for(User::factory())->create();

    $this->patch(route('decorations.update', $decoration), [
        'shelf_id' => $shelf->id,
        'after_book_id' => null,
        'sort' => 0,
    ])->assertNotFound();
});

it('elimina permanentemente un objeto propio', function () {
    $decoration = Decoration::factory()->for($this->user)->create(['kind' => 'lamp']);

    $this->delete(route('decorations.destroy', $decoration))
        ->assertRedirect()
        ->assertSessionHas('success', __('ui.decoration_permanently_deleted', [
            'name' => __('ui.decoration_lamp'),
        ]));

    expect(Decoration::find($decoration->id))->toBeNull();
});

it('no permite eliminar permanentemente un objeto ajeno', function () {
    $decoration = Decoration::factory()->for(User::factory())->create();

    $this->delete(route('decorations.destroy', $decoration))->assertForbidden();
});

it('responde con una página de inertia al eliminar permanentemente un objeto', function () {
    $decoration = Decoration::factory()->for($this->user)->create(['kind' => 'lamp']);

    $delete = $this->delete(route('decorations.destroy', $decoration), [], [
        'X-Inertia' => 'true',
        'X-Requested-With' => 'XMLHttpRequest',
        'Referer' => route('library.index'),
    ]);

    expect($delete->status())->toBe(303);

    $location = $delete->headers->get('Location');

    expect($location)->not->toBeNull();

    $follow = $this->get($location, [
        'X-Inertia' => 'true',
        'X-Requested-With' => 'XMLHttpRequest',
        'X-Inertia-Version' => app(InertiaMiddleware::class)->version(request()),
    ]);

    expect($follow->status())->toBe(200)
        ->and($follow->headers->get('X-Inertia'))->toBe('true')
        ->and($follow->headers->get('Content-Type'))->toContain('application/json');

    $page = json_decode($follow->getContent(), true);

    expect($page['component'])->toBe('Library/Index')
        ->and($page['props']['flash']['success'])->toBe(__('ui.decoration_permanently_deleted', [
            'name' => __('ui.decoration_lamp'),
        ]))
        ->and($page['props']['decorations'])->toBe([]);

    expect(Decoration::find($decoration->id))->toBeNull();
});

it('devuelve todos los objetos propios al inventario', function () {
    $mine = Decoration::factory()->for($this->user)->create();
    $theirs = Decoration::factory()->for(User::factory())->create();

    $this->delete(route('decorations.clear'))
        ->assertRedirect()
        ->assertSessionHas('success', __('ui.decorations_cleared'));

    expect($mine->fresh())->not->toBeNull()
        ->and($mine->fresh()->shelf_id)->toBeNull()
        ->and(Decoration::find($theirs->id))->not->toBeNull();
});

it('no entrega las decoraciones en las estanterías', function () {
    $shelf = Shelf::factory()->for($this->user)->create(['position' => 0]);
    Decoration::factory()->for($this->user)->for($shelf)->create(['kind' => 'cup']);

    $this->get(route('shelves.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->missing('shelves.0.decorations'));
});

it('entrega solo las decoraciones propias en el módulo de decoraciones', function () {
    $shelf = Shelf::factory()->for($this->user)->create(['name' => 'Mi estantería']);
    Decoration::factory()->for($this->user)->for($shelf)->create(['kind' => 'plant']);

    $other = User::factory()->create();
    $otherShelf = Shelf::factory()->for($other)->create();
    Decoration::factory()->for($other)->for($otherShelf)->create(['kind' => 'dragon_verde']);

    $this->get(route('decorations.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('Decorations/Index')
            ->has('decorations', 1)
            ->where('decorations.0.kind', 'plant')
            ->where('decorations.0.shelf.name', 'Mi estantería'));
});

it('conserva los tipos originales y añade accesorios y compañeros literarios', function () {
    expect(Decoration::KINDS)->toContain('cup', 'open_book', 'photo_frame')
        ->and(Decoration::KINDS)->toContain('arbol_de_navidad', 'calabaza_iluminada', 'libro_encantado')
        ->and(Decoration::KINDS)->toContain('bandeja_de_desayuno', 'arbol_pequeno', 'bonsai', 'espada')
        ->and(Decoration::KINDS)->toContain('brujula', 'conejo', 'dragon_verde', 'pajaro_sobre_rama')
        ->and(Decoration::KINDS)->toContain('pergamino', 'diario_antiguo', 'cuaderno_floral', 'gafas_de_lectura', 'caja_de_correspondencia')
        ->and(Decoration::KINDS)->toContain('taza_de_ceramica_floral', 'taza_de_cafe', 'tetera_antigua', 'cafetera', 'frasco_de_galletas', 'plato_con_pastel', 'cofre_de_madera', 'cesta_de_mimbre', 'cojin_decorativo', 'pequena_manta')
        ->and(Decoration::KINDS)->toContain('girasol', 'lavanda', 'hortensias', 'orquidea', 'cactus', 'suculentas', 'helecho', 'terrario', 'ramo_de_flores_secas', 'planta_colgante')
        ->and(Decoration::KINDS)->toContain('vela_clasica', 'vela_floral', 'vela_dentro_de_un_frasco', 'candelabro_antiguo', 'lampara_de_escritorio', 'lampara_vintage', 'lampara_de_cristal', 'lampara_lunar')
        ->and(Decoration::KINDS)->not->toContain('skull', 'cage', 'astrolabe', 'magnifying_glass');
});

it('rechaza los objetos retirados del catálogo', function (string $kind) {
    Shelf::factory()->for($this->user)->create();

    $this->post(route('decorations.store'), ['kind' => $kind, 'color' => 'cream'])
        ->assertSessionHasErrors('kind');

    expect($this->user->decorations()->count())->toBe(0);
})->with([
    'skull',
    'cage',
    'astrolabe',
    'magnifying_glass',
]);

it('acepta accesorios y compañeros literarios', function (string $kind) {
    Shelf::factory()->for($this->user)->create([
        'name' => 'Mi estantería',
        'position' => 0,
    ]);

    $this->post(route('decorations.store'), ['kind' => $kind, 'color' => 'cream'])
        ->assertRedirect()
        ->assertSessionHas('success', __('ui.decoration_added', [
            'name' => __('ui.decoration_'.$kind),
            'shelf' => 'Mi estantería',
        ]));

    expect($this->user->decorations()->sole()->kind)->toBe($kind);
})->with([
    'vase',
    'lantern',
    'clock',
    'brujula',
    'key',
    'globe',
    'typewriter',
    'open_book',
    'owl',
    'gato_negro',
    'gato_blanco',
    'conejo',
    'zorro',
    'erizo',
    'dragon_verde',
    'dragon_violeta',
    'dragon_negro',
    'pajaro_sobre_rama',
    'pergamino',
    'diario_antiguo',
    'cuaderno_floral',
    'gafas_de_lectura',
    'caja_de_correspondencia',
    'taza_de_ceramica_floral',
    'taza_de_cafe',
    'taza_de_chocolate_caliente',
    'tetera_antigua',
    'cafetera',
    'frasco_de_galletas',
    'plato_con_pastel',
    'cofre_de_madera',
    'cesta_de_mimbre',
    'cojin_decorativo',
    'pequena_manta',
    'tulipanes',
    'girasol',
    'lavanda',
    'hortensias',
    'margaritas',
    'orquidea',
    'cactus',
    'suculentas',
    'helecho',
    'terrario',
    'ramo_de_flores_secas',
    'planta_colgante',
    'vela_clasica',
    'vela_floral',
    'vela_dentro_de_un_frasco',
    'candelabro_antiguo',
    'lampara_de_escritorio',
    'lampara_vintage',
    'lampara_de_cristal',
    'lampara_lunar',
    'vela_romantica',
]);

it('acepta decoraciones de temporada durante su ventana anual sin perder el identificador', function (string $kind, string $instant) {
    CarbonImmutable::setTestNow(CarbonImmutable::parse($instant, 'UTC'));
    Shelf::factory()->for($this->user)->create([
        'name' => 'Mi estantería',
        'position' => 0,
    ]);

    $this->post(route('decorations.store'), ['kind' => $kind, 'color' => 'cream'])
        ->assertRedirect();

    expect($this->user->decorations()->sole()->kind)->toBe($kind);
})->with([
    ['calendario_de_ano_nuevo', '2027-01-01 05:00:00'],
    ['libro_encantado', '2026-04-25 18:00:00'],
    ['calabaza_iluminada', '2026-10-15 12:00:00'],
    ['arbol_de_navidad', '2026-12-15 12:00:00'],
    ['carta_de_amor', '2026-02-14 12:00:00'],
]);
