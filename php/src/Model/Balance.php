<?php

namespace Platio\Sdk\Model;

class Balance
{
    public function __construct(
        public readonly int $shop_id,
        public readonly string $currency,
        public readonly string $type,
        public readonly string $balance,
        public readonly string $hold,
        public readonly string $available
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['shop_id'],
            $data['currency'],
            $data['type'],
            $data['balance'],
            $data['hold'],
            $data['available']
        );
    }
}