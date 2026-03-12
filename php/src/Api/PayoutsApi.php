<?php

namespace Platio\Sdk\Api;

use Platio\Sdk\HttpClient;
use Platio\Sdk\Model\Payout;
use Platio\Sdk\Model\PayoutDetail;

class PayoutsApi
{
    public function __construct(private readonly HttpClient $httpClient)
    {
    }

    /**
     * Get list of payouts
     *
     * @param array $filters Filters for the payouts list
     * @return array Array with 'data' and 'meta' keys
     */
    public function list(array $filters = []): array
    {
        $response = $this->httpClient->get('/payouts', $filters);
        
        $payouts = array_map(
            fn($data) => Payout::fromArray($data),
            $response['data'] ?? []
        );
        
        return [
            'data' => $payouts,
            'meta' => $response['meta'] ?? null
        ];
    }

    /**
     * Create a new payout
     */
    public function create(array $data): array
    {
        $response = $this->httpClient->post('/payouts', $data);
        
        return $response;
    }

    /**
     * Get a payout by ID
     */
    public function get(int $id): PayoutDetail
    {
        $response = $this->httpClient->get("/payouts/{$id}");
        
        return PayoutDetail::fromArray($response['data']);
    }
}