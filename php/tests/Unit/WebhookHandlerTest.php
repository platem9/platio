<?php

namespace Platio\Sdk\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Platio\Sdk\Model\WebhookPayload;
use Platio\Sdk\Webhook\WebhookHandler;

class WebhookHandlerTest extends TestCase
{
    public function test_parse_webhook_payload(): void
    {
        $handler = new WebhookHandler();
        $json = '{"id": 123, "amount": "1500.00", "currency": "rub", "uuid": "order-123", "payment_status": "success"}';
        
        $payload = $handler->parse($json);
        
        $this->assertInstanceOf(WebhookPayload::class, $payload);
        $this->assertEquals(123, $payload->id);
        $this->assertEquals('1500.00', $payload->amount);
        $this->assertEquals('rub', $payload->currency);
        $this->assertEquals('order-123', $payload->uuid);
        $this->assertEquals('success', $payload->payment_status);
    }

    public function test_is_success_method(): void
    {
        $handler = new WebhookHandler();
        $json = '{"id": 123, "amount": "1500.00", "currency": "rub", "uuid": "order-123", "payment_status": "success"}';
        
        $payload = $handler->parse($json);
        
        $this->assertTrue($payload->isSuccess());
        $this->assertFalse($payload->isCanceled());
    }

    public function test_is_canceled_method(): void
    {
        $handler = new WebhookHandler();
        $json = '{"id": 123, "amount": "1500.00", "currency": "rub", "uuid": "order-123", "payment_status": "cancel"}';
        
        $payload = $handler->parse($json);
        
        $this->assertFalse($payload->isSuccess());
        $this->assertTrue($payload->isCanceled());
    }
}