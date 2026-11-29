<?php

use App\Models\ShopCategory;
use App\Models\ShopCombo;
use App\Models\ShopOrder;
use App\Models\ShopProduct;
use App\Models\ShopProductImage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

function shopProductPng(string $name): UploadedFile
{
    return UploadedFile::fake()->createWithContent(
        $name,
        base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==')
    );
}

it('prohige el panel a una cuenta normal', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('shop.admin.index'))
        ->assertForbidden();
});

it('muestra el panel con productos y pedidos pendientes reales', function () {
    $master = User::factory()->master()->create();
    $category = ShopCategory::factory()->create();
    ShopProduct::factory()->for($category)->create(['name' => 'Tesoro real', 'price_cop' => 5000, 'stock' => 3]);
    $customer = User::factory()->create(['name' => 'Cliente Real']);
    ShopOrder::factory()->create(['user_id' => $customer->id, 'status' => 'pendiente', 'total_cop' => 5000]);

    $this->actingAs($master)->get(route('shop.admin.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Shop/Admin/Index')
            ->where('stats.products', 1)
            ->has('recentProducts', 1)
            ->where('recentProducts.0.name', 'Tesoro real')
            ->has('pendingOrders', 1)
            ->where('pendingOrders.0.customer', 'Cliente Real')
        );
});

it('permite al master crear y editar un producto con imagen', function () {
    Storage::fake('public');
    $master = User::factory()->master()->create();
    $category = ShopCategory::factory()->create();

    $this->actingAs($master)->post(route('shop.admin.products.store'), [
        'category_id' => $category->id,
        'name' => 'Marcador de luna',
        'description' => 'Descripción completa',
        'price_cop' => 12500,
        'stock' => 8,
        'is_active' => 1,
        'is_featured' => 1,
        'images' => [shopProductPng('uno.png'), shopProductPng('dos.png')],
    ])->assertRedirect();

    $product = ShopProduct::where('name', 'Marcador de luna')->firstOrFail();
    expect($product->images)->toHaveCount(2)
        ->and($product->price_cop)->toBe(12500)
        ->and($product->stock)->toBe(8)
        ->and($product->description)->toBe('Descripción completa');

    $this->patch(route('shop.admin.products.update', $product), [
        'category_id' => $category->id,
        'name' => 'Marcador de luna editado',
        'price_cop' => 13000,
        'stock' => 6,
        'is_active' => 0,
    ])->assertRedirect();

    expect($product->fresh()->name)->toBe('Marcador de luna editado')
        ->and($product->fresh()->is_active)->toBeFalse();
});

it('crea un combo con productos, cantidades y precio propio', function () {
    $master = User::factory()->master()->create();
    $p1 = ShopProduct::factory()->create();
    $p2 = ShopProduct::factory()->create();

    $this->actingAs($master)->post(route('shop.admin.combos.store'), [
        'name' => 'Kit de lectura mágica',
        'description' => 'Todo para tu próxima lectura',
        'price_cop' => 39900,
        'is_active' => 1,
        'items' => [
            ['product_id' => $p1->id, 'quantity' => 1],
            ['product_id' => $p2->id, 'quantity' => 2],
        ],
    ])->assertRedirect();

    $combo = ShopCombo::where('name', 'Kit de lectura mágica')->firstOrFail();
    expect($combo->items)->toHaveCount(2)
        ->and($combo->price_cop)->toBe(39900);
});

it('cambia el estado de un pedido y devuelve el stock al rechazarlo', function () {
    $master = User::factory()->master()->create();
    $user = User::factory()->create();
    $product = ShopProduct::factory()->create(['stock' => 10, 'price_cop' => 1000]);
    $this->actingAs($user)
        ->post(route('shop.cart.store'), ['buyable_type' => 'product', 'buyable_id' => $product->id, 'quantity' => 2]);
    $this->actingAs($user)->post(route('shop.orders.store'), [
        'delivery_address' => 'Calle Luna 123',
        'delivery_phone' => '3001234567',
    ]);

    $order = $user->orders()->first();

    $this->actingAs($master)
        ->patch(route('shop.admin.orders.update', $order), ['status' => 'confirmado'])
        ->assertRedirect();
    expect($order->fresh()->status)->toBe('confirmado');

    $this->patch(route('shop.admin.orders.update', $order), ['status' => 'rechazado'])
        ->assertRedirect();
    expect($order->fresh()->status)->toBe('rechazado')
        ->and($product->fresh()->stock)->toBe(10);
});

it('añade imagenes al editar sin borrar las anteriores', function () {
    Storage::fake('public');
    $master = User::factory()->master()->create();
    $category = ShopCategory::factory()->create();
    $product = ShopProduct::factory()->for($category)->create();
    Storage::disk('public')->put('shop/old.png', 'contenido');
    ShopProductImage::factory()->for($product)->create(['path' => 'shop/old.png']);
    ShopProductImage::factory()->for($product)->create(['path' => 'shop/old2.png']);

    $this->actingAs($master)->patch(route('shop.admin.products.update', $product), [
        'category_id' => $category->id,
        'name' => 'Producto editado',
        'price_cop' => 20000,
        'stock' => 3,
        'images' => [shopProductPng('nueva.png')],
    ])->assertRedirect();

    expect($product->fresh()->images)->toHaveCount(3);
});
