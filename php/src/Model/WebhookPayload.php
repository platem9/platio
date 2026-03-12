<?php

namespace Platio\Sdk\Model;

class WebhookPayload
{
    public function __construct(
        public readonly int $id,
        public readonly string $amount,
        public readonly string $currency,
        public readonly string $uuid,
        public readonly string $payment_status
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'],
            $data['amount'],
            $data['currency'],
            $data['uuid'],
            $data['payment_status']
        );
    }

    public function isSuccess(): bool
    {
        return $this->payment_status === 'success';
    }

    public function isCanceled(): bool
    {
        return $this->payment_status === 'cancel';
    }
}