<?php

namespace Platio\Sdk\Api;

use Platio\Sdk\HttpClient;
use Platio\Sdk\Model\Payment;
use Platio\Sdk\Model\PaymentDetail;
use Platio\Sdk\Model\Receipt;

class PaymentsApi
{
    public function __construct(private readonly HttpClient $httpClient)
    {
    }

    /**
     * Get list of payments
     *
     * @param array $filters Filters for the payments list
     * @return array Array with 'data' and 'meta' keys
     */
    public function list(array $filters = []): array
    {
        $response = $this->httpClient->get('/payments', $filters);
        
        $payments = array_map(
            fn($data) => Payment::fromArray($data),
            $response['data'] ?? []
        );
        
        return [
            'data' => $payments,
            'meta' => $response['meta'] ?? null
        ];
    }

    /**
     * Create a new payment
     */
    public function create(array $data): array
    {
        $response = $this->httpClient->post('/payments', $data);
        
        return $response;
    }

    /**
     * Get a payment by ID
     */
    public function get(int $id): PaymentDetail
    {
        $response = $this->httpClient->get("/payments/{$id}");
        
        return PaymentDetail::fromArray($response['data']);
    }

    /**
     * Refund a payment
     */
    public function refund(int $id): array
    {
        $response = $this->httpClient->put("/payments/{$id}", []);
        
        return $response;
    }

    /**
     * Get receipts for a payment
     */
    public function getReceipts(int $id): array
    {
        $response = $this->httpClient->get("/payments/{$id}/receipt");
        
        return array_map(
            fn($data) => Receipt::fromArray($data),
            $response['data']['items'] ?? []
        );
    }
}