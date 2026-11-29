<?php

use Illuminate\Support\Facades\Schema;

it('elimina los campos simplificados de shop_products', function () {
    expect(Schema::hasColumn('shop_products', 'short_description'))->toBeFalse()
        ->and(Schema::hasColumn('shop_products', 'sort_order'))->toBeFalse()
        ->and(Schema::hasColumn('shop_products', 'description'))->toBeTrue();
});
