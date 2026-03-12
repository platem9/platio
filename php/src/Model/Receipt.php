<?php

namespace Platio\Sdk\Model;

class Receipt
{
    public function __construct(
        public readonly int $id,
        public readonly string $type,
        public readonly string $status,
        public readonly string $created_at
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'],
            $data['type'],
            $data['status'],
            $data['created_at']
        );
    }
}