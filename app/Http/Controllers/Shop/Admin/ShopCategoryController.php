<?php

namespace App\Http\Controllers\Shop\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\StoreCategoryRequest;
use App\Http\Requests\Shop\UpdateCategoryRequest;
use App\Models\ShopCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ShopCategoryController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Shop/Admin/Categories', [
            'categories' => ShopCategory::orderBy('sort_order')->get()->toArray(),
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['name'], '-');

        ShopCategory::create($data);

        return back()->with('success', __('ui.shop_category_created'));
    }

    public function update(UpdateCategoryRequest $request, ShopCategory $category): RedirectResponse
    {
        $category->update($request->validated());

        return back()->with('success', __('ui.shop_category_updated'));
    }

    public function destroy(ShopCategory $category): RedirectResponse
    {
        $category->update(['is_active' => false]);

        return back();
    }
}
