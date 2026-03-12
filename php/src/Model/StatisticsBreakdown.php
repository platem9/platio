<?php

namespace Platio\Sdk\Model;

class StatisticsBreakdown
{
    public function __construct(
        public readonly array $by_status,
        public readonly array $by_method,
        public readonly array $period,
        public readonly array $shop
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['by_status'] ?? [],
            $data['by_method'] ?? [],
            $data['period'] ?? [],
            $data['shop'] ?? []
        );
    }
}