<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\ShopCombo;
use App\Services\Shop\ShopInventoryService;
use Inertia\Inertia;
use Inertia\Response;

class ShopComboController extends Controller
{
    public function __construct(private ShopInventoryService $inventory) {}

    public function show(ShopCombo $combo): Response
    {
        abort_unless($combo->is_active, 404);
        $combo->load('items.product');

        return Inertia::render('Shop/ComboShow', [
            'combo' => [
                'id' => $combo->id,
                'name' => $combo->name,
                'description' => $combo->description,
                'price_cop' => $combo->price_cop,
                'availability' => $this->inventory->comboAvailability($combo),
                'image_url' => $combo->image_path ? route('shop.images.combos', $combo) : null,
                'items' => $combo->items->map(fn ($item) => [
                    'name' => $item->product->name,
                    'quantity' => $item->quantity,
                ])->toArray(),
            ],
        ]);
    }
}
