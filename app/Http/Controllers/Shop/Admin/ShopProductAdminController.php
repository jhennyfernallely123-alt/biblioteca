<?php

namespace App\Http\Controllers\Shop\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\StoreProductRequest;
use App\Http\Requests\Shop\UpdateProductRequest;
use App\Models\ShopCategory;
use App\Models\ShopProduct;
use App\Models\ShopProductImage;
use App\Services\Shop\ShopImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ShopProductAdminController extends Controller
{
    public function __construct(private ShopImageService $images) {}

    public function index(): Response
    {
        return Inertia::render('Shop/Admin/Products/Index', [
            'products' => ShopProduct::with('category')->latest()->get()->toArray(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Shop/Admin/Products/Form', [
            'product' => null,
            'categories' => ShopCategory::where('is_active', true)->orderBy('sort_order')->get()->toArray(),
        ]);
    }

    public function edit(ShopProduct $product): Response
    {
        return Inertia::render('Shop/Admin/Products/Form', [
            'product' => $product->load('images'),
            'categories' => ShopCategory::where('is_active', true)->orderBy('sort_order')->get()->toArray(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['name'], '-').'-'.Str::random(5);
        $images = $data['images'] ?? [];
        unset($data['images']);

        $product = ShopProduct::create($data);

        foreach ($images as $index => $image) {
            $product->images()->create([
                'path' => $this->images->store($image),
                'sort_order' => $index,
            ]);
        }

        return to_route('shop.admin.products.edit', $product)->with('success', __('ui.shop_product_created'));
    }

    public function update(UpdateProductRequest $request, ShopProduct $product): RedirectResponse
    {
        $data = $request->validated();
        $images = $data['images'] ?? [];
        unset($data['images']);

        $product->update($data);

        $sortOrder = (int) $product->images()->max('sort_order') + 1;
        foreach ($images as $image) {
            $product->images()->create([
                'path' => $this->images->store($image),
                'sort_order' => $sortOrder++,
            ]);
        }

        return back()->with('success', __('ui.shop_product_updated'));
    }

    public function destroyImage(ShopProduct $product, ShopProductImage $image): RedirectResponse
    {
        abort_unless($image->product_id === $product->id, 403);

        $this->images->delete($image->path);
        $image->delete();

        return back();
    }

    public function destroy(ShopProduct $product): RedirectResponse
    {
        $product->update(['is_active' => false]);

        return back();
    }
}
