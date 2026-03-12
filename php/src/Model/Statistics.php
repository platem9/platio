<?php

namespace Platio\Sdk\Model;

class Statistics
{
    public function __construct(
        public readonly array $kpi,
        public readonly array $daily_stats,
        public readonly array $withdrawals,
        public readonly array $withdrawals_pagination,
        public readonly array $period,
        public readonly array $shop
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['kpi'] ?? [],
            $data['daily_stats'] ?? [],
            $data['withdrawals'] ?? [],
            $data['withdrawals_pagination'] ?? [],
            $data['period'] ?? [],
            $data['shop'] ?? []
        );
    }
}