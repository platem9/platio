<?php

namespace Platio\Sdk\Model;

class Payout
{
    public function __construct(
        public readonly int $id,
        public readonly int $shop_id,
        public readonly string $shop_title,
        public readonly string $amount,
        public readonly string $currency,
        public readonly int $status,
        public readonly string $status_text,
        public readonly string $recipient,
        public readonly string $payment_account,
        public readonly string $bank_name,
        public readonly string $created_at
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'],
            $data['shop_id'],
            $data['shop_title'],
            $data['amount'],
            $data['currency'],
            $data['status'],
            $data['status_text'],
            $data['recipient'],
            $data['payment_account'],
            $data['bank_name'],
            $data['created_at']
        );
    }
}