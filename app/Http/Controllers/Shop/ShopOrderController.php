<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\StoreOrderRequest;
use App\Models\ShopOrder;
use App\Services\Shop\ShopOrderService;
use App\Services\Shop\ShopWhatsAppService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ShopOrderController extends Controller
{
    public function __construct(private ShopOrderService $orders, private ShopWhatsAppService $whatsapp) {}

    public function index(): Response
    {
        return Inertia::render('Shop/Orders/Index', [
            'orders' => auth()->user()->orders()->with('items')->latest()->get()
                ->map(fn (ShopOrder $order) => [
                    'id' => $order->id,
                    'status' => $order->status,
                    'total_cop' => $order->total_cop,
                    'created_at' => $order->created_at->toDateString(),
                    'items_count' => $order->items->count(),
                ])->toArray(),
        ]);
    }

    public function show(ShopOrder $order): Response
    {
        $this->authorize('view', $order);

        return Inertia::render('Shop/Orders/Show', [
            'order' => [
                'id' => $order->id,
                'status' => $order->status,
                'total_cop' => $order->total_cop,
                'delivery_address' => $order->delivery_address,
                'delivery_phone' => $order->delivery_phone,
                'payment_method' => $order->payment_method,
                'created_at' => $order->created_at->toDateString(),
                'items' => $order->items->map(fn ($item) => [
                    'name' => $item->name_snapshot,
                    'quantity' => $item->quantity,
                    'unit_price_cop' => $item->unit_price_cop,
                    'subtotal_cop' => $item->subtotal_cop,
                ])->toArray(),
            ],
        ]);
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $order = $this->orders->place(
            auth()->user(),
            $request->validated('delivery_address'),
            $request->validated('delivery_phone')
        );

        if (! $this->whatsapp->notify($order)) {
            return to_route('shop.orders.show', $order)->with('warning', __('ui.shop_whatsapp_failed'));
        }

        return to_route('shop.orders.show', $order)->with('success', __('ui.shop_order_submitted'));
    }
}
