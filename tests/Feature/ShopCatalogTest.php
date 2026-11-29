<?php

use App\Models\ShopCategory;
use App\Models\ShopCombo;
use App\Models\ShopComboItem;
use App\Models\ShopProduct;
use App\Models\ShopProductImage;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('relaciona categorias, productos, imagenes y combos', function () {
    $category = ShopCategory::factory()->create();
    $product = ShopProduct::factory()->for($category)->create();
    $image = ShopProductImage::factory()->for($product)->create();
    $combo = ShopCombo::factory()->create();
    ShopComboItem::factory()->for($combo)->for($product)->create(['quantity' => 2]);

    expect($product->category->is($category))->toBeTrue()
        ->and($product->images)->toHaveCount(1)
        ->and($image->product->is($product))->toBeTrue()
        ->and($combo->items)->toHaveCount(1)
        ->and($combo->items->first()->product->is($product))->toBeTrue()
        ->and($combo->items->first()->quantity)->toBe(2);
});

it('muestra el catalogo con categorias, destacados y combos', function () {
    $category = ShopCategory::factory()->create(['is_active' => true]);
    ShopProduct::factory()->for($category)->create(['is_active' => true, 'is_featured' => true]);
    ShopProduct::factory()->for($category)->create(['is_active' => true]);
    ShopProduct::factory()->for($category)->create(['is_active' => false]);
    ShopCombo::factory()->create(['is_active' => true]);

    $this->actingAs(User::factory()->create())
        ->get(route('shop.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Shop/Index')
            ->where('title', 'Rincón Mágico')
            ->has('categories', 8)
            ->has('featured', 1)
            ->has('products', 2)
            ->has('combos', 1)
        );
});

it('filtra el catalogo por categoria y busqueda', function () {
    $cat1 = ShopCategory::factory()->create();
    $cat2 = ShopCategory::factory()->create();
    ShopProduct::factory()->for($cat1)->create(['name' => 'Cuaderno de estrellas', 'is_active' => true]);
    ShopProduct::factory()->for($cat2)->create(['name' => 'Lapicero azul', 'is_active' => true]);

    $this->actingAs(User::factory()->create())
        ->get(route('shop.index', ['category' => $cat1->id, 'q' => 'estrellas']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('products', 1)
            ->where('products.0.name', 'Cuaderno de estrellas')
        );
});

it('expone todas las urls de imagen del producto en el catalogo', function () {
    $category = ShopCategory::factory()->create();
    $product = ShopProduct::factory()->for($category)->create(['is_active' => true]);
    $first = ShopProductImage::factory()->for($product)->create(['path' => 'shop/uno.jpg']);
    $second = ShopProductImage::factory()->for($product)->create(['path' => 'shop/dos.jpg']);

    $this->actingAs(User::factory()->create())
        ->get(route('shop.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('products.0.image_url', route('shop.images.products', $first))
            ->where('products.0.image_urls', [
                route('shop.images.products', $first),
                route('shop.images.products', $second),
            ])
        );
});

it('ordena el catalogo alfabeticamente y usa una sola descripcion', function () {
    $category = ShopCategory::factory()->create();
    ShopProduct::factory()->for($category)->create(['name' => 'Zeta', 'description' => 'Texto zeta', 'is_active' => true]);
    ShopProduct::factory()->for($category)->create(['name' => 'Alfa', 'description' => 'Texto alfa', 'is_active' => true]);

    $this->actingAs(User::factory()->create())
        ->get(route('shop.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('products.0.name', 'Alfa')
            ->where('products.0.description', 'Texto alfa')
            ->where('products.1.name', 'Zeta')
        );
});
