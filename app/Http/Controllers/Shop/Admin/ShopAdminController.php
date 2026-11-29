<?php

namespace App\Http\Controllers\Shop\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShopCategory;
use App\Models\ShopCombo;
use App\Models\ShopOrder;
use App\Models\ShopProduct;
use Inertia\Inertia;
use Inertia\Response;

class ShopAdminController extends Controller
{
    public function index(): Response
    {
        $recentProducts = ShopProduct::query()
            ->with('category', 'images')
            ->latest()
            ->take(6)
            ->get()
            ->map(fn (ShopProduct $product) => [
                'id' => $product->id,
                'name' => $product->name,
                'category' => $product->category?->name,
                'price_cop' => $product->price_cop,
                'stock' => $product->stock,
                'image_url' => $product->images->first()
                    ? route('shop.images.products', $product->images->first())
                    : null,
            ])->toArray();

        $pendingOrders = ShopOrder::query()
            ->with('user')
            ->where('status', 'pendiente')
            ->latest()
            ->take(5)
            ->get()
            ->map(fn (ShopOrder $order) => [
                'id' => $order->id,
                'customer' => $order->user?->name,
                'total_cop' => $order->total_cop,
                'created_at' => $order->created_at->toDateString(),
            ])->toArray();

        return Inertia::render('Shop/Admin/Index', [
            'stats' => [
                'products' => ShopProduct::count(),
                'categories' => ShopCategory::count(),
                'combos' => ShopCombo::count(),
                'pending_orders' => ShopOrder::where('status', 'pendiente')->count(),
            ],
            'recentProducts' => $recentProducts,
            'pendingOrders' => $pendingOrders,
        ]);
    }
}
