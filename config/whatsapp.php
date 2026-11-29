<?php

return [
    'access_token' => env('WHATSAPP_ACCESS_TOKEN'),
    'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),
    'notify_phone' => env('WHATSAPP_NOTIFY_PHONE'),
    'template' => env('WHATSAPP_TEMPLATE_NAME', 'pedido_nuevo'),
    'language' => env('WHATSAPP_TEMPLATE_LANG', 'es'),
    'version' => env('WHATSAPP_GRAPH_VERSION', 'v21.0'),
];
