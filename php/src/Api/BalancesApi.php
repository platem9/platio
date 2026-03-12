<?php

namespace Platio\Sdk\Api;

use Platio\Sdk\HttpClient;
use Platio\Sdk\Model\Balance;

class BalancesApi
{
    public function __construct(private readonly HttpClient $httpClient)
    {
    }

    /**
     * Get balances for a shop
     *
     * @return Balance[]
     */
    public function getByShop(int $shopId): array
    {
        $response = $this->httpClient->get("/shops/{$shopId}/balances");
        
        return array_map(
            fn($data) => Balance::fromArray($data),
            $response['data'] ?? []
        );
    }
}