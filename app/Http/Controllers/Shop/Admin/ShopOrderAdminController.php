<?php

namespace App\Http\Controllers\Shop\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\UpdateOrderStatusRequest;
use App\Models\ShopOrder;
use App\Services\Shop\ShopOrderService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ShopOrderAdminController extends Controller
{
    public function __construct(private ShopOrderService $orders) {}

    public function index(): Response
    {
        return Inertia::render('Shop/Admin/Orders/Index', [
            'orders' => ShopOrder::with('user')->latest()->get()
                ->map(fn (ShopOrder $order) => [
                    'id' => $order->id,
                    'customer' => $order->user->name,
                    'status' => $order->status,
                    'total_cop' => $order->total_cop,
                    'created_at' => $order->created_at->toDateString(),
                ])->toArray(),
        ]);
    }

    public function show(ShopOrder $order): Response
    {
        return Inertia::render('Shop/Admin/Orders/Show', [
            'order' => $order->load(['user', 'items'])->toArray(),
        ]);
    }

    public function update(UpdateOrderStatusRequest $request, ShopOrder $order): RedirectResponse
    {
        $status = $request->validated('status');

        if ($status === 'rechazado' && $order->status !== 'rechazado') {
            $this->orders->reject($order);
        } else {
            $order->update(['status' => $status]);
        }

        return back()->with('success', __('ui.shop_order_status_updated'));
    }
}
