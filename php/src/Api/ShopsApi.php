<?php

namespace Platio\Sdk\Api;

use Platio\Sdk\HttpClient;
use Platio\Sdk\Model\Shop;

class ShopsApi
{
    public function __construct(private readonly HttpClient $httpClient)
    {
    }

    /**
     * Get list of shops
     *
     * @return Shop[]
     */
    public function list(): array
    {
        $response = $this->httpClient->get('/shops');
        
        return array_map(
            fn($data) => Shop::fromArray($data),
            $response['data'] ?? []
        );
    }

    /**
     * Update payment settings for a shop
     */
    public function updatePaymentSettings(int $shopId, array $data): array
    {
        $response = $this->httpClient->put("/shops/{$shopId}/payment-settings", $data);
        
        return $response;
    }

    /**
     * Update payout settings for a shop
     */
    public function updatePayoutSettings(int $shopId, array $data): array
    {
        $response = $this->httpClient->put("/shops/{$shopId}/payout-settings", $data);
        
        return $response;
    }
}