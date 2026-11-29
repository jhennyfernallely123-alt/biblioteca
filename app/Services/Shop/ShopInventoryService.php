<?php

namespace App\Services\Shop;

use App\Models\ShopCombo;
use App\Models\ShopProduct;

class ShopInventoryService
{
    public function productAvailability(ShopProduct $product): int
    {
        return $product->is_active ? max(0, $product->stock) : 0;
    }

    public function comboAvailability(ShopCombo $combo): int
    {
        if (! $combo->is_active || $combo->items->isEmpty()) {
            return 0;
        }

        return $combo->items->reduce(function (int $available, $item) {
            $product = $item->product;

            if (! $product?->is_active) {
                return 0;
            }

            return min($available, intdiv(max(0, $product->stock), $item->quantity));
        }, PHP_INT_MAX);
    }
}
