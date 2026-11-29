<?php

namespace App\Services\Shop;

use App\Models\ShopCategory;
use App\Models\ShopCombo;
use App\Models\ShopProduct;
use Illuminate\Database\Eloquent\Builder;

class ShopCatalogService
{
    public function __construct(private ShopInventoryService $inventory) {}

    private function imageUrls(ShopProduct $product): array
    {
        return $product->images->map(fn ($image) => route('shop.images.products', $image))->toArray();
    }

    public function categories(): array
    {
        return ShopCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug'])
            ->toArray();
    }

    public function products(?int $categoryId, ?string $search): array
    {
        return ShopProduct::query()
            ->with('images')
            ->where('is_active', true)
            ->when($categoryId, fn (Builder $q) => $q->where('category_id', $categoryId))
            ->when(filled($search), fn (Builder $q) => $q
                ->where(function (Builder $inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                }))
            ->orderBy('name')
            ->get()
            ->map(fn (ShopProduct $product) => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'price_cop' => $product->price_cop,
                'availability' => $this->inventory->productAvailability($product),
                'image_url' => $product->images->first()
                    ? route('shop.images.products', $product->images->first())
                    : null,
                'image_urls' => $this->imageUrls($product),
                'category' => $product->category->name,
            ])
            ->toArray();
    }

    public function featured(): array
    {
        return ShopProduct::query()
            ->with('images')
            ->where(['is_active' => true, 'is_featured' => true])
            ->orderBy('name')
            ->get()
            ->map(fn (ShopProduct $product) => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'price_cop' => $product->price_cop,
                'availability' => $this->inventory->productAvailability($product),
                'image_url' => $product->images->first()
                    ? route('shop.images.products', $product->images->first())
                    : null,
                'image_urls' => $this->imageUrls($product),
                'category' => $product->category->name,
            ])
            ->toArray();
    }

    public function combos(): array
    {
        return ShopCombo::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(fn (ShopCombo $combo) => [
                'id' => $combo->id,
                'name' => $combo->name,
                'slug' => $combo->slug,
                'description' => $combo->description,
                'price_cop' => $combo->price_cop,
                'availability' => $this->inventory->comboAvailability($combo),
                'image_url' => $combo->image_path ? route('shop.images.combos', $combo) : null,
            ])
            ->toArray();
    }
}
