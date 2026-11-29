<?php

use App\Models\ShopOrder;
use App\Models\User;
use App\Services\Shop\ShopWhatsAppService;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    config()->set('whatsapp.access_token', 'token-de-prueba');
    config()->set('whatsapp.phone_number_id', '123456789');
    config()->set('whatsapp.notify_phone', '573001112233');
    config()->set('whatsapp.template', 'pedido_nuevo');
    config()->set('whatsapp.language', 'es');
    config()->set('whatsapp.version', 'v21.0');
});

it('envia la direccion y el telefono al whatsapp de la master', function () {
    Http::fake(['graph.facebook.com/*' => Http::response(['success' => true], 200)]);

    $order = ShopOrder::factory()->create([
        'user_id' => User::factory(),
        'delivery_address' => 'Calle Luna 123',
        'delivery_phone' => '3001234567',
        'payment_method' => 'contra_entrega',
        'total_cop' => 45000,
    ]);

    expect(app(ShopWhatsAppService::class)->notify($order))->toBeTrue();

    Http::assertSent(fn ($request) => $request->url() === 'https://graph.facebook.com/v21.0/123456789/messages'
        && $request['to'] === '573001112233'
        && str_contains($request['template']['components'][0]['parameters'][0]['text'], 'Calle Luna 123')
        && str_contains($request['template']['components'][0]['parameters'][0]['text'], '3001234567'));
});

it('no lanza excepciones si la api falla', function () {
    Http::fake(['graph.facebook.com/*' => Http::response(['error' => 'boom'], 400)]);

    $order = ShopOrder::factory()->create([
        'user_id' => User::factory(),
        'delivery_address' => 'Calle Luna 123',
        'delivery_phone' => '3001234567',
        'payment_method' => 'contra_entrega',
    ]);

    expect(app(ShopWhatsAppService::class)->notify($order))->toBeFalse();
});
