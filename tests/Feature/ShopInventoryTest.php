<?php

use App\Models\ShopCombo;
use App\Models\ShopComboItem;
use App\Models\ShopProduct;
use App\Services\Shop\ShopInventoryService;

it('calcula la disponibilidad de un combo por el componente mas limitante', function () {
    $p1 = ShopProduct::factory()->create(['stock' => 10]);
    $p2 = ShopProduct::factory()->create(['stock' => 3]);
    $combo = ShopCombo::factory()->create();
    ShopComboItem::factory()->for($combo)->for($p1)->create(['quantity' => 2]);
    ShopComboItem::factory()->for($combo)->for($p2)->create(['quantity' => 1]);

    $service = app(ShopInventoryService::class);

    expect($service->productAvailability($p1))->toBe(10)
        ->and($service->productAvailability($p2))->toBe(3)
        ->and($service->comboAvailability($combo))->toBe(3);
});

it('devuelve disponibilidad cero si un componente del combo esta inactivo', function () {
    $p1 = ShopProduct::factory()->create(['stock' => 10]);
    $p2 = ShopProduct::factory()->create(['stock' => 10, 'is_active' => false]);
    $combo = ShopCombo::factory()->create();
    ShopComboItem::factory()->for($combo)->for($p1)->create(['quantity' => 1]);
    ShopComboItem::factory()->for($combo)->for($p2)->create(['quantity' => 1]);

    expect(app(ShopInventoryService::class)->comboAvailability($combo))->toBe(0);
});
