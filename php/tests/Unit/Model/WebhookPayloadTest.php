<?php

namespace Platio\Sdk\Tests\Unit\Model;

use PHPUnit\Framework\TestCase;
use Platio\Sdk\Model\WebhookPayload;

class WebhookPayloadTest extends TestCase
{
    public function test_create_from_array(): void
    {
        $data = [
            'id' => 123,
            'amount' => '1500.00',
            'currency' => 'rub',
            'uuid' => 'order-123',
            'payment_status' => 'success'
        ];
        
        $payload = WebhookPayload::fromArray($data);
        
        $this->assertInstanceOf(WebhookPayload::class, $payload);
        $this->assertEquals(123, $payload->id);
        $this->assertEquals('1500.00', $payload->amount);
        $this->assertEquals('rub', $payload->currency);
        $this->assertEquals('order-123', $payload->uuid);
        $this->assertEquals('success', $payload->payment_status);
    }

    public function test_is_success_method(): void
    {
        $data = [
            'id' => 123,
            'amount' => '1500.00',
            'currency' => 'rub',
            'uuid' => 'order-123',
            'payment_status' => 'success'
        ];
        
        $payload = WebhookPayload::fromArray($data);
        
        $this->assertTrue($payload->isSuccess());
        $this->assertFalse($payload->isCanceled());
    }

    public function test_is_canceled_method(): void
    {
        $data = [
            'id' => 123,
            'amount' => '1500.00',
            'currency' => 'rub',
            'uuid' => 'order-123',
            'payment_status' => 'cancel'
        ];
        
        $payload = WebhookPayload::fromArray($data);
        
        $this->assertFalse($payload->isSuccess());
        $this->assertTrue($payload->isCanceled());
    }
}