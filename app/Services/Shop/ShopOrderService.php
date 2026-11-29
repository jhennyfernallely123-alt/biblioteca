<?php

namespace App\Services\Shop;

use App\Models\ShopCombo;
use App\Models\ShopOrder;
use App\Models\ShopProduct;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShopOrderService
{
    public function __construct(private ShopInventoryService $inventory) {}

    public function place(User $user, string $deliveryAddress, string $deliveryPhone): ShopOrder
    {
        $cart = $user->cart;

        if (! $cart || $cart->items->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => __('ui.shop_cart_empty'),
            ]);
        }

        $cart->load('items.buyable');

        $consumption = [];
        $lines = [];
        $total = 0;

        foreach ($cart->items as $item) {
            $buyable = $item->buyable;
            $isProduct = $buyable instanceof ShopProduct;
            $lineTotal = $buyable->price_cop * $item->quantity;
            $total += $lineTotal;

            $lines[] = [
                'buyable_type' => $isProduct ? ShopProduct::class : ShopCombo::class,
                'buyable_id' => $item->buyable_id,
                'name_snapshot' => $buyable->name,
                'unit_price_cop' => $buyable->price_cop,
                'quantity' => $item->quantity,
                'subtotal_cop' => $lineTotal,
            ];

            $components = $isProduct
                ? collect([$buyable->id => $item->quantity])
                : $buyable->items->mapWithKeys(fn ($comboItem) => [
                    $comboItem->product_id => $comboItem->quantity * $item->quantity,
                ]);

            foreach ($components as $productId => $needed) {
                $consumption[$productId] = ($consumption[$productId] ?? 0) + $needed;
            }
        }

        return DB::transaction(function () use ($user, $cart, $deliveryAddress, $deliveryPhone, $lines, $total, $consumption) {
            $products = ShopProduct::query()
                ->whereIn('id', array_keys($consumption))
                ->where('is_active', true)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($consumption as $productId => $needed) {
                $product = $products->get($productId);

                if (! $product || $product->stock < $needed) {
                    throw ValidationException::withMessages([
                        'cart' => __('ui.shop_stock_changed'),
                    ]);
                }
            }

            foreach ($consumption as $productId => $needed) {
                $products->get($productId)->decrement('stock', $needed);
            }

            $order = ShopOrder::create([
                'user_id' => $user->id,
                'status' => 'pendiente',
                'total_cop' => $total,
                'delivery_address' => $deliveryAddress,
                'delivery_phone' => $deliveryPhone,
                'payment_method' => 'contra_entrega',
            ]);

            foreach ($lines as $line) {
                $order->items()->create($line);
            }

            $cart->items()->delete();

            return $order;
        });
    }

    public function reject(ShopOrder $order): void
    {
        abort_unless(in_array($order->status, ['pendiente', 'confirmado'], true), 422);

        DB::transaction(function () use ($order) {
            $order->load('items.buyable');

            foreach ($order->items as $item) {
                $buyable = $item->buyable;

                if (! $buyable) {
                    continue;
                }

                if ($buyable instanceof ShopProduct) {
                    $buyable->increment('stock', $item->quantity);

                    continue;
                }

                foreach ($buyable->items as $comboItem) {
                    $comboItem->product->increment('stock', $comboItem->quantity * $item->quantity);
                }
            }

            $order->update(['status' => 'rechazado']);
        });
    }
}
