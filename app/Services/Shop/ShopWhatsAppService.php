<?php

namespace App\Services\Shop;

use App\Models\ShopOrder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class ShopWhatsAppService
{
    public function notify(ShopOrder $order): bool
    {
        $token = config('whatsapp.access_token');
        $phoneNumberId = config('whatsapp.phone_number_id');
        $notifyPhone = config('whatsapp.notify_phone');

        if (! $token || ! $phoneNumberId || ! $notifyPhone) {
            Log::warning('WhatsApp no configurado: pedido '.$order->id.' sin aviso.');

            return false;
        }

        $order->loadMissing('items', 'user');

        $lines = $order->items->map(fn ($item) => __('ui.shop_wa_item', [
            'quantity' => $item->quantity,
            'name' => $item->name_snapshot,
            'subtotal' => '$ '.number_format($item->subtotal_cop, 0, ',', '.'),
        ]))->implode("\n");

        $message = __('ui.shop_wa_message', [
            'id' => $order->id,
            'customer' => $order->user->name,
            'total' => '$ '.number_format($order->total_cop, 0, ',', '.'),
            'payment' => __('ui.shop_payment_on_delivery'),
            'address' => $order->delivery_address,
            'phone' => $order->delivery_phone,
            'items' => $lines,
        ]);

        try {
            $response = Http::withToken($token)->timeout(10)->post(
                'https://graph.facebook.com/'.config('whatsapp.version').'/'.$phoneNumberId.'/messages',
                [
                    'messaging_product' => 'whatsapp',
                    'to' => $notifyPhone,
                    'type' => 'template',
                    'template' => [
                        'name' => config('whatsapp.template'),
                        'language' => ['code' => config('whatsapp.language')],
                        'components' => [[
                            'type' => 'body',
                            'parameters' => [['type' => 'text', 'text' => $message]],
                        ]],
                    ],
                ]
            );

            if ($response->failed()) {
                Log::warning('WhatsApp rechazo el aviso del pedido '.$order->id.': HTTP '.$response->status());

                return false;
            }

            return true;
        } catch (Throwable $e) {
            Log::warning('No se pudo enviar el aviso de WhatsApp del pedido '.$order->id.': '.$e->getMessage());

            return false;
        }
    }
}
