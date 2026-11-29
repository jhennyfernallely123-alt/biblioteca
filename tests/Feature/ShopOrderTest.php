<?php

use App\Models\ShopCombo;
use App\Models\ShopComboItem;
use App\Models\ShopProduct;
use App\Models\User;
use Illuminate\Support\Facades\Http;

it('crea un pedido, descuenta stock y vacia el carrito', function () {
    $user = User::factory()->create();
    $p1 = ShopProduct::factory()->create(['stock' => 5, 'price_cop' => 1000, 'is_active' => true]);
    $p2 = ShopProduct::factory()->create(['stock' => 4, 'price_cop' => 2000, 'is_active' => true]);
    $combo = ShopCombo::factory()->create(['price_cop' => 2500, 'is_active' => true]);
    ShopComboItem::factory()->for($combo)->for($p1)->create(['quantity' => 1]);
    ShopComboItem::factory()->for($combo)->for($p2)->create(['quantity' => 2]);

    $delivery = [
        'delivery_address' => 'Calle Luna 123',
        'delivery_phone' => '3001234567',
    ];

    $this->actingAs($user)
        ->post(route('shop.cart.store'), ['buyable_type' => 'product', 'buyable_id' => $p1->id, 'quantity' => 2]);
    $this->actingAs($user)
        ->post(route('shop.cart.store'), ['buyable_type' => 'combo', 'buyable_id' => $combo->id, 'quantity' => 1]);

    $this->post(route('shop.orders.store'), $delivery)->assertRedirect();

    $order = $user->orders()->first();
    expect($order->status)->toBe('pendiente')
        ->and($order->total_cop)->toBe(1000 * 2 + 2500)
        ->and($order->items)->toHaveCount(2)
        ->and($p1->fresh()->stock)->toBe(5 - 2 - 1)
        ->and($p2->fresh()->stock)->toBe(4 - 2)
        ->and($user->cart->fresh()->items)->toHaveCount(0)
        ->and($order->delivery_address)->toBe('Calle Luna 123')
        ->and($order->delivery_phone)->toBe('3001234567')
        ->and($order->payment_method)->toBe('contra_entrega');
});

it('rechaza el pedido si el stock cambio y no descuenta nada', function () {
    $user = User::factory()->create();
    $product = ShopProduct::factory()->create(['stock' => 2, 'price_cop' => 1000, 'is_active' => true]);

    $this->actingAs($user)
        ->post(route('shop.cart.store'), ['buyable_type' => 'product', 'buyable_id' => $product->id, 'quantity' => 2]);

    $product->update(['stock' => 1]);

    $this->post(route('shop.orders.store'), [
        'delivery_address' => 'Calle Luna 123',
        'delivery_phone' => '3001234567',
    ])->assertSessionHasErrors('cart');
    expect($user->orders()->count())->toBe(0)
        ->and($product->fresh()->stock)->toBe(1);
});

it('guarda snapshots y no permite ver pedidos ajenos', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $product = ShopProduct::factory()->create(['stock' => 3, 'price_cop' => 1500, 'is_active' => true]);

    $this->actingAs($owner)
        ->post(route('shop.cart.store'), ['buyable_type' => 'product', 'buyable_id' => $product->id, 'quantity' => 1]);
    $this->actingAs($owner)->post(route('shop.orders.store'), [
        'delivery_address' => 'Calle Luna 123',
        'delivery_phone' => '3001234567',
    ]);

    $order = $owner->orders()->first();
    $product->update(['price_cop' => 9999, 'name' => 'Otro nombre']);

    expect($order->items->first()->name_snapshot)->not->toBe('Otro nombre')
        ->and($order->items->first()->unit_price_cop)->toBe(1500);

    $this->actingAs($other)->get(route('shop.orders.show', $order))->assertForbidden();
});

it('exige direccion y telefono en el checkout', function () {
    $user = User::factory()->create();
    $product = ShopProduct::factory()->create(['stock' => 3, 'is_active' => true]);
    $this->actingAs($user)->post(route('shop.cart.store'), [
        'buyable_type' => 'product', 'buyable_id' => $product->id, 'quantity' => 1,
    ]);

    $this->post(route('shop.orders.store'))->assertSessionHasErrors(['delivery_address', 'delivery_phone']);
    expect($user->orders()->count())->toBe(0);
});

it('avisa por whatsapp despues de crear el pedido', function () {
    Http::fake(['graph.facebook.com/*' => Http::response(['success' => true], 200)]);
    config()->set('whatsapp.access_token', 'token-de-prueba');
    config()->set('whatsapp.phone_number_id', '123456789');
    config()->set('whatsapp.notify_phone', '573001112233');

    $user = User::factory()->create();
    $product = ShopProduct::factory()->create(['stock' => 3, 'is_active' => true]);
    $this->actingAs($user)->post(route('shop.cart.store'), [
        'buyable_type' => 'product', 'buyable_id' => $product->id, 'quantity' => 1,
    ]);

    $this->post(route('shop.orders.store'), [
        'delivery_address' => 'Calle Luna 123',
        'delivery_phone' => '3001234567',
    ])->assertRedirect();

    Http::assertSentCount(1);
    expect($user->orders()->count())->toBe(1);
});

it('guarda el pedido aunque falle whatsapp', function () {
    Http::fake(['graph.facebook.com/*' => Http::response(['error' => 'boom'], 400)]);
    config()->set('whatsapp.access_token', 'token-de-prueba');
    config()->set('whatsapp.phone_number_id', '123456789');
    config()->set('whatsapp.notify_phone', '573001112233');

    $user = User::factory()->create();
    $product = ShopProduct::factory()->create(['stock' => 3, 'is_active' => true]);
    $this->actingAs($user)->post(route('shop.cart.store'), [
        'buyable_type' => 'product', 'buyable_id' => $product->id, 'quantity' => 1,
    ]);

    $this->post(route('shop.orders.store'), [
        'delivery_address' => 'Calle Luna 123',
        'delivery_phone' => '3001234567',
    ])->assertRedirect()->assertSessionHas('warning');

    expect($user->orders()->count())->toBe(1);
});
