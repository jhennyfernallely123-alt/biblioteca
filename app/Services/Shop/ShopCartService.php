<?php

namespace App\Services\Shop;

use App\Models\ShopCart;
use App\Models\ShopCartItem;
use App\Models\ShopCombo;
use App\Models\ShopProduct;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class ShopCartService
{
    public function __construct(private ShopInventoryService $inventory) {}

    public function forUser(User $user): ShopCart
    {
        return ShopCart::firstOrCreate(['user_id' => $user->id]);
    }

    public function mapType(string $type): string
    {
        return match ($type) {
            'product' => ShopProduct::class,
            'combo' => ShopCombo::class,
            default => throw ValidationException::withMessages(['buyable_type' => __('ui.shop_type_invalid')]),
        };
    }

    public function buyable(string $type, int $id): ShopProduct|ShopCombo
    {
        $class = $this->mapType($type);

        return $class::query()->where('is_active', true)->findOrFail($id);
    }

    public function availability(ShopProduct|ShopCombo $buyable): int
    {
        return $buyable instanceof ShopProduct
            ? $this->inventory->productAvailability($buyable)
            : $this->inventory->comboAvailability($buyable);
    }

    public function add(User $user, string $type, int $id, int $quantity): ShopCartItem
    {
        $buyable = $this->buyable($type, $id);
        $cart = $this->forUser($user);

        $current = $cart->items()
            ->where('buyable_type', $this->mapType($type))
            ->where('buyable_id', $id)
            ->first()?->quantity ?? 0;

        if ($current + $quantity > $this->availability($buyable)) {
            throw ValidationException::withMessages([
                'quantity' => __('ui.shop_stock_insufficient'),
            ]);
        }

        return $cart->items()->updateOrCreate(
            ['buyable_type' => $this->mapType($type), 'buyable_id' => $id],
            ['quantity' => $current + $quantity]
        );
    }

    public function update(ShopCartItem $item, int $quantity): void
    {
        if ($quantity > $this->availability($item->buyable)) {
            throw ValidationException::withMessages([
                'quantity' => __('ui.shop_stock_insufficient'),
            ]);
        }

        $item->update(['quantity' => $quantity]);
    }

    public function contents(User $user): array
    {
        $cart = $this->forUser($user);
        $cart->load('items.buyable.images');

        return $cart->items->map(function (ShopCartItem $item) {
            $buyable = $item->buyable;
            $isProduct = $buyable instanceof ShopProduct;

            return [
                'id' => $item->id,
                'type' => $isProduct ? 'product' : 'combo',
                'buyable_id' => $item->buyable_id,
                'name' => $buyable->name,
                'quantity' => $item->quantity,
                'unit_price_cop' => $buyable->price_cop,
                'subtotal_cop' => $buyable->price_cop * $item->quantity,
                'availability' => $this->availability($buyable),
                'image_url' => $isProduct
                    ? ($buyable->images->first() ? route('shop.images.products', $buyable->images->first()) : null)
                    : ($buyable->image_path ? route('shop.images.combos', $buyable) : null),
                'url' => $isProduct
                    ? route('shop.products.show', $buyable)
                    : route('shop.combos.show', $buyable),
            ];
        })->toArray();
    }

    public function totals(User $user): array
    {
        $items = $this->contents($user);

        return [
            'count' => collect($items)->sum('quantity'),
            'subtotal_cop' => collect($items)->sum('subtotal_cop'),
            'total_cop' => collect($items)->sum('subtotal_cop'),
        ];
    }
}
