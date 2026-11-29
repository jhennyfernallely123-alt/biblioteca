<?php

namespace App\Http\Controllers\Shop\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\StoreComboRequest;
use App\Http\Requests\Shop\UpdateComboRequest;
use App\Models\ShopCombo;
use App\Models\ShopProduct;
use App\Services\Shop\ShopImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ShopComboAdminController extends Controller
{
    public function __construct(private ShopImageService $images) {}

    public function index(): Response
    {
        return Inertia::render('Shop/Admin/Combos/Index', [
            'combos' => ShopCombo::latest()->get()->toArray(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Shop/Admin/Combos/Form', [
            'combo' => null,
            'products' => ShopProduct::where('is_active', true)->orderBy('name')->get(['id', 'name'])->toArray(),
        ]);
    }

    public function edit(ShopCombo $combo): Response
    {
        return Inertia::render('Shop/Admin/Combos/Form', [
            'combo' => $combo->load('items'),
            'products' => ShopProduct::where('is_active', true)->orderBy('name')->get(['id', 'name'])->toArray(),
        ]);
    }

    public function store(StoreComboRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $items = $data['items'];
        $image = $data['image'] ?? null;
        unset($data['items'], $data['image']);
        $data['slug'] = $data['slug'] ?? Str::slug($data['name'], '-').'-'.Str::random(5);

        $combo = ShopCombo::create($data);
        foreach ($items as $item) {
            $combo->items()->create($item);
        }
        if ($image) {
            $combo->update(['image_path' => $this->images->store($image)]);
        }

        return to_route('shop.admin.combos.edit', $combo)->with('success', __('ui.shop_combo_created'));
    }

    public function update(UpdateComboRequest $request, ShopCombo $combo): RedirectResponse
    {
        $data = $request->validated();
        $items = $data['items'];
        $image = $data['image'] ?? null;
        unset($data['items'], $data['image']);

        $combo->update($data);
        $combo->items()->delete();
        foreach ($items as $item) {
            $combo->items()->create($item);
        }
        if ($image) {
            $this->images->delete($combo->image_path);
            $combo->update(['image_path' => $this->images->store($image)]);
        }

        return back()->with('success', __('ui.shop_combo_updated'));
    }

    public function destroy(ShopCombo $combo): RedirectResponse
    {
        $combo->update(['is_active' => false]);

        return back();
    }
}
