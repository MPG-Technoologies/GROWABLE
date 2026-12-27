<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class PayMongoGateway
{
    public function checkout(string $reference, int $amountCentavos, string $description, string $successUrl, string $cancelUrl): array
    {
        $secret = config('services.paymongo.secret');
        if (! $secret) {
            throw new RuntimeException('PAYMONGO_SECRET_KEY is not configured.');
        }

        $response = Http::withBasicAuth($secret, '')
            ->acceptJson()
            ->post('https://api.paymongo.com/v1/checkout_sessions', [
                'data' => [
                    'attributes' => [
                        'send_email_receipt' => false,
                        'show_description' => true,
                        'show_line_items' => true,
                        'description' => $description,
                        'line_items' => [[
                            'currency' => 'PHP',
                            'amount' => $amountCentavos,
                            'name' => $description,
                            'quantity' => 1,
                        ]],
                        'payment_method_types' => ['gcash', 'paymaya', 'card'],
                        'success_url' => $successUrl,
                        'cancel_url' => $cancelUrl,
                        'reference_number' => $reference,
                    ],
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('PayMongo checkout creation failed: '.$response->body());
        }

        $data = $response->json('data');

        return [
            'provider_ref' => $data['id'] ?? null,
            'checkout_url' => $data['attributes']['checkout_url'] ?? null,
        ];
    }

    public function verifySignature(string $rawBody, ?string $signatureHeader): bool
    {
        $secret = config('services.paymongo.webhook_secret');
        if (! $secret || ! $signatureHeader) {
            return false;
        }

        $parts = collect(explode(',', $signatureHeader))
            ->mapWithKeys(function ($part) {
                [$key, $value] = array_pad(explode('=', $part, 2), 2, null);
                return [$key => $value];
            });

        $timestamp = $parts->get('t');
        $given = $parts->get('te') ?? $parts->get('v1') ?? $parts->get('li');
        $payloads = $timestamp ? ["{$timestamp}.{$rawBody}", $rawBody] : [$rawBody];

        foreach ($payloads as $payload) {
            if ($given && hash_equals(hash_hmac('sha256', $payload, $secret), $given)) {
                return true;
            }
        }

        return false;
    }
}
