<?php

namespace Platio\Sdk\Model;

class PagePaginationMeta
{
    public function __construct(
        public readonly int $current_page,
        public readonly int $last_page,
        public readonly int $per_page,
        public readonly int $total
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['current_page'],
            $data['last_page'],
            $data['per_page'],
            $data['total']
        );
    }
}