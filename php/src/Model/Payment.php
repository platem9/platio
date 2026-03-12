<?php

namespace Platio\Sdk\Model;

class Payment
{
    public function __construct(
        public readonly int $id,
        public readonly int $shop_id,
        public readonly string $shop_title,
        public readonly string $uuid,
        public readonly string $external_id,
        public readonly string $client,
        public readonly string $amount,
        public readonly string $currency,
        public readonly int $status,
        public readonly string $status_text,
        public readonly ?string $payment_method,
        public readonly string $description,
        public readonly string $created_at,
        public readonly ?string $paid_date
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'],
            $data['shop_id'],
            $data['shop_title'],
            $data['uuid'],
            $data['external_id'] ?? '',
            $data['client'],
            $data['amount'],
            $data['currency'],
            $data['status'],
            $data['status_text'],
            $data['payment_method'] ?? null,
            $data['description'],
            $data['created_at'],
            $data['paid_date'] ?? null
        );
    }
}