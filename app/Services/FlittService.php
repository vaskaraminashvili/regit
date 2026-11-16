<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class FlittService
{
    public const MIN_AMOUNT = 50; // GEL, per Flitt installment docs

    public const ORDER_PREFIX = 'regit-';

    public function isConfigured(): bool
    {
        return filled(config('services.flitt.merchant_id')) && filled(config('services.flitt.secret_key'));
    }

    /** sha1(secret|values sorted by key), skipping empty/non-scalar values and the signature fields. */
    public function signature(array $params): string
    {
        unset($params['signature'], $params['response_signature_string']);

        $params = array_filter($params, fn ($value) => is_scalar($value) && $value !== '');
        ksort($params);

        return sha1(implode('|', [config('services.flitt.secret_key'), ...array_values($params)]));
    }

    public function signatureIsValid(array $params): bool
    {
        return hash_equals($this->signature($params), (string) ($params['signature'] ?? ''));
    }

    /** Amount in tetri, as sent to Flitt. */
    public function amountFor(Order $order): int
    {
        return $order->total * 100;
    }

    /** Creates the TBC installment checkout and returns the URL the customer is redirected to. */
    public function createCheckoutUrl(Order $order): string
    {
        $params = [
            'merchant_id' => (int) config('services.flitt.merchant_id'),
            'order_id' => self::ORDER_PREFIX.$order->id,
            'order_desc' => 'Regit order #'.$order->id,
            'amount' => $this->amountFor($order),
            'currency' => 'GEL',
            'payment_systems' => 'installments',
            'payment_method' => 'tbc',
            'response_url' => route('flitt.return', $order),
            'server_callback_url' => route('flitt.callback'),
        ];
        $params['signature'] = $this->signature($params);

        $response = Http::acceptJson()
            ->timeout(20)
            ->post('https://pay.flitt.com/api/checkout/url', ['request' => $params]);

        $url = $response->json('response.checkout_url');

        if ($response->failed() || $response->json('response.response_status') !== 'success' || ! filled($url)) {
            throw new RuntimeException($response->json('response.error_message') ?: 'განვადების განაცხადი ვერ შეიქმნა.');
        }

        return $url;
    }
}
