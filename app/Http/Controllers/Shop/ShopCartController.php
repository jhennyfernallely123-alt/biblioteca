<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\AddCartItemRequest;
use App\Http\Requests\Shop\UpdateCartItemRequest;
use App\Models\ShopCartItem;
use App\Services\Shop\ShopCartService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ShopCartController extends Controller
{
    public function __construct(private ShopCartService $cart) {}

    public function index(): Response
    {
        return Inertia::render('Shop/Cart', [
            'items' => $this->cart->contents(auth()->user()),
            'totals' => $this->cart->totals(auth()->user()),
        ]);
    }

    public function store(AddCartItemRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->cart->add(auth()->user(), $data['buyable_type'], (int) $data['buyable_id'], (int) $data['quantity']);

        return back()->with('success', __('ui.shop_added_to_cart'));
    }

    public function update(UpdateCartItemRequest $request, ShopCartItem $item): RedirectResponse
    {
        abort_unless($item->cart->user_id === auth()->id(), 403);

        $this->cart->update($item, (int) $request->validated('quantity'));

        return back();
    }

    public function destroy(ShopCartItem $item): RedirectResponse
    {
        abort_unless($item->cart->user_id === auth()->id(), 403);

        $item->delete();

        return back();
    }

    public function clear(): RedirectResponse
    {
        auth()->user()->cart?->items()->delete();

        return back();
    }
}
