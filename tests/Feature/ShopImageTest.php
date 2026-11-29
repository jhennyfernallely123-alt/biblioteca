<?php

use App\Models\ShopCombo;
use App\Models\ShopProduct;
use App\Models\ShopProductImage;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

it('sirve imagenes de producto y combo solo a usuarias autenticadas', function () {
    Storage::fake('public');
    Storage::disk('public')->put('shop/test.jpg', 'contenido');

    $image = ShopProductImage::factory()->create(['path' => 'shop/test.jpg']);
    $combo = ShopCombo::factory()->create(['image_path' => 'shop/test.jpg']);

    $this->get(route('shop.images.products', $image))->assertRedirect(route('login'));
    $this->get(route('shop.images.combos', $combo))->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create())
        ->get(route('shop.images.products', $image))->assertOk();
    $this->actingAs(User::factory()->create())
        ->get(route('shop.images.combos', $combo))->assertOk();
});

it('muestra el detalle del producto con galeria y disponibilidad', function () {
    $product = ShopProduct::factory()->create(['stock' => 4, 'is_active' => true]);
    ShopProductImage::factory()->for($product)->create();

    $this->actingAs(User::factory()->create())
        ->get(route('shop.products.show', $product))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Shop/ProductShow')
            ->where('product.stock', 4)
            ->has('product.images', 1)
        );
});
