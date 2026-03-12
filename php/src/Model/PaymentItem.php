<?php

namespace Platio\Sdk\Model;

class PaymentItem
{
    public function __construct(
        public readonly int $id,
        public readonly string $description,
        public readonly float|int $quantity,
        public readonly float $price,
        public readonly int $vat_code,
        public readonly int $payment_subject,
        public readonly int $payment_mode
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'],
            $data['description'],
            $data['quantity'],
            $data['price'],
            $data['vat_code'],
            $data['payment_subject'],
            $data['payment_mode']
        );
    }
}