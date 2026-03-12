<?php

namespace Platio\Sdk\Model;

class Notification
{
    public function __construct(
        public readonly string $id,
        public readonly string $user_text,
        public readonly ?string $read_at,
        public readonly string $created_at
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'],
            $data['user_text'],
            $data['read_at'] ?? null,
            $data['created_at']
        );
    }
}