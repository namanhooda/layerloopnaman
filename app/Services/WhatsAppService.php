<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    public function sendOrderConfirmation(
        $phone,
        $name,
        $orderId,
        $orderDate
    ) {
        $version = config('services.whatsapp.version');
        $phoneId = config('services.whatsapp.phone_number_id');
        $token = config('services.whatsapp.token');

        $url = "https://graph.facebook.com/{$version}/{$phoneId}/messages";

        $response = Http::withToken($token)
            ->acceptJson()
            ->post($url, [
                'messaging_product' => 'whatsapp',
                'to' => $phone,
                'type' => 'template',
                'template' => [
                    'name' => 'jaspers_market_order_confirmation_v1',
                    'language' => [
                        'code' => 'en_US'
                    ],
                    'components' => [
                        [
                            'type' => 'body',
                            'parameters' => [
                                [
                                    'type' => 'text',
                                    'text' => $name
                                ],
                                [
                                    'type' => 'text',
                                    'text' => (string) $orderId
                                ],
                                [
                                    'type' => 'text',
                                    'text' => $orderDate
                                ]
                            ]
                        ]
                    ]
                ]
            ]);

        return [
            'success' => $response->successful(),
            'status' => $response->status(),
            'response' => $response->json()
        ];
    }
}
