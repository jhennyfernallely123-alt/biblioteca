<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Services\Shop\ShopCatalogService;
use Inertia\Inertia;
use Inertia\Response;

class ShopController extends Controller
{
    public function __construct(private ShopCatalogService $catalog) {}

    public function index(): Response
    {
        $category = request()->integer('category') ?: null;
        $search = request()->string('q')->toString() ?: null;

        return Inertia::render('Shop/Index', [
            'title' => 'Rincón Mágico',
            'subtitle' => 'Pequeños tesoros para grandes historias',
            'categories' => $this->catalog->categories(),
            'featured' => $this->catalog->featured(),
            'products' => $this->catalog->products($category, $search),
            'combos' => $this->catalog->combos(),
            'filters' => ['category' => $category, 'q' => $search],
            'cartCount' => auth()->user()->cart?->items->sum('quantity') ?? 0,
        ]);
    }
}
