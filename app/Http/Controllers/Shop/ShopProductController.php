<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\ShopProduct;
use App\Services\Shop\ShopInventoryService;
use Inertia\Inertia;
use Inertia\Response;

class ShopProductController extends Controller
{
    public function __construct(private ShopInventoryService $inventory) {}

    public function show(ShopProduct $product): Response
    {
        abort_unless($product->is_active, 404);
        $product->load('images', 'category');

        return Inertia::render('Shop/ProductShow', [
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'description' => $product->description,
                'description' => $product->description,
                'price_cop' => $product->price_cop,
                'stock' => $product->stock,
                'availability' => $this->inventory->productAvailability($product),
                'category' => $product->category->name,
                'images' => $product->images->map(fn ($image) => [
                    'id' => $image->id,
                    'url' => route('shop.images.products', $image),
                ])->toArray(),
            ],
        ]);
    }
}
