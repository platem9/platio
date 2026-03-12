<?php

namespace Platio\Sdk\Model;

class Shop
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $url,
        public readonly int $status,
        public readonly string $status_text,
        public readonly bool $allow_payments,
        public readonly bool $allow_payouts
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'],
            $data['title'],
            $data['url'],
            $data['status'],
            $data['status_text'],
            $data['allow_payments'],
            $data['allow_payouts']
        );
    }
}