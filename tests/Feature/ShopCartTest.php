<?php

use App\Models\ShopCombo;
use App\Models\ShopComboItem;
use App\Models\ShopProduct;
use App\Models\User;

function shopCartUser(): User
{
    return User::factory()->create();
}

it('agrega un producto al carrito del usuario', function () {
    $user = shopCartUser();
    $product = ShopProduct::factory()->create(['stock' => 5, 'is_active' => true]);

    $this->actingAs($user)
        ->post(route('shop.cart.store'), ['buyable_type' => 'product', 'buyable_id' => $product->id, 'quantity' => 2])
        ->assertRedirect();

    expect($user->cart->items)->toHaveCount(1)
        ->and($user->cart->items->first()->buyable->is($product))->toBeTrue()
        ->and($user->cart->items->first()->quantity)->toBe(2);
});

it('rechaza agregar mas unidades de las disponibles', function () {
    $product = ShopProduct::factory()->create(['stock' => 1, 'is_active' => true]);

    $this->actingAs(shopCartUser())
        ->post(route('shop.cart.store'), ['buyable_type' => 'product', 'buyable_id' => $product->id, 'quantity' => 3])
        ->assertSessionHasErrors('quantity');
});

it('rechaza agregar un combo cuya disponibilidad es menor', function () {
    $p1 = ShopProduct::factory()->create(['stock' => 4, 'is_active' => true]);
    $p2 = ShopProduct::factory()->create(['stock' => 1, 'is_active' => true]);
    $combo = ShopCombo::factory()->create(['is_active' => true]);
    ShopComboItem::factory()->for($combo)->for($p1)->create(['quantity' => 1]);
    ShopComboItem::factory()->for($combo)->for($p2)->create(['quantity' => 1]);

    $this->actingAs(shopCartUser())
        ->post(route('shop.cart.store'), ['buyable_type' => 'combo', 'buyable_id' => $combo->id, 'quantity' => 2])
        ->assertSessionHasErrors('quantity');
});

it('actualiza cantidades y elimina items del carrito', function () {
    $user = shopCartUser();
    $product = ShopProduct::factory()->create(['stock' => 5, 'is_active' => true]);

    $this->actingAs($user)
        ->post(route('shop.cart.store'), ['buyable_type' => 'product', 'buyable_id' => $product->id, 'quantity' => 1]);

    $item = $user->cart->items->first();

    $this->patch(route('shop.cart.items.update', $item), ['quantity' => 3])->assertRedirect();
    expect($item->fresh()->quantity)->toBe(3);

    $this->delete(route('shop.cart.items.destroy', $item))->assertRedirect();
    expect($user->cart->fresh()->items)->toHaveCount(0);
});

it('no permite modificar el carrito de otra usuaria', function () {
    $owner = shopCartUser();
    $product = ShopProduct::factory()->create(['stock' => 5, 'is_active' => true]);
    $this->actingAs($owner)->post(route('shop.cart.store'), [
        'buyable_type' => 'product', 'buyable_id' => $product->id, 'quantity' => 1,
    ]);
    $item = $owner->cart->items->first();

    $this->actingAs(shopCartUser())
        ->patch(route('shop.cart.items.update', $item), ['quantity' => 2])
        ->assertForbidden();
});
