<?php

namespace App\Services\Payments;

use Illuminate\Http\Client\Factory as HttpFactory;
use RuntimeException;

class PayMongoService
{
    public function __construct(private HttpFactory $http) {}
    public function createCheckout(string $reference, int $amountCentavos, string $successUrl, string $cancelUrl): array
    {
        $key = config('services.paymongo.secret_key');
        if (!$key) throw new RuntimeException('PayMongo sandbox secret key is not configured.');
        $response = $this->http->baseUrl(config('services.paymongo.base_url'))->withBasicAuth($key, '')->acceptJson()->post('/v2/checkout_sessions', ['data' => ['attributes' => ['line_items' => [['name' => 'RentSpace invoice ' . $reference, 'amount' => $amountCentavos, 'currency' => 'PHP', 'quantity' => 1]], 'payment_method_types' => ['gcash'], 'success_url' => $successUrl, 'cancel_url' => $cancelUrl, 'reference_number' => $reference]]]);
        if (!$response->successful()) throw new RuntimeException('PayMongo Checkout creation failed.');
        return $response->json('data');
    }
}
