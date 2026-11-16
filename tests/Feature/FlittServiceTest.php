<?php

namespace Tests\Feature;

use App\Services\FlittService;
use Tests\TestCase;

class FlittServiceTest extends TestCase
{
    // Flitt's docs print the hash 91ea7da4... for this string, but that value does not match
    // sha1 of the string they show. cd0edb71... is the real sha1, and live API calls signed
    // this way are accepted by Flitt's test merchant (1549901 / "test").
    public function test_signature_is_sha1_of_secret_and_sorted_values(): void
    {
        config(['services.flitt.secret_key' => 'test']);

        $params = [
            'order_id' => 'TestOrder2',
            'merchant_id' => 1549901,
            'order_desc' => 'Test payment',
            'amount' => 1000,
            'currency' => 'GEL',
            'server_callback_url' => 'http://myshop/callback/',
            'empty_is_skipped' => '',
        ];

        $service = new FlittService;

        $this->assertSame('cd0edb710cbbdb6c2a4d965cdb91fdfabc343215', $service->signature($params));
        $this->assertTrue($service->signatureIsValid($params + ['signature' => 'cd0edb710cbbdb6c2a4d965cdb91fdfabc343215']));
        $this->assertFalse($service->signatureIsValid($params + ['signature' => 'bad']));
    }
}
