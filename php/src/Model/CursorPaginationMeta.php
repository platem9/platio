<?php

namespace Platio\Sdk\Model;

class CursorPaginationMeta
{
    public function __construct(
        public readonly int $per_page,
        public readonly ?string $next_cursor,
        public readonly ?string $prev_cursor,
        public readonly bool $has_more
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['per_page'],
            $data['next_cursor'] ?? null,
            $data['prev_cursor'] ?? null,
            $data['has_more']
        );
    }
}