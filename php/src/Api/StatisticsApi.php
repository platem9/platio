<?php

namespace Platio\Sdk\Api;

use Platio\Sdk\HttpClient;
use Platio\Sdk\Model\Statistics;
use Platio\Sdk\Model\StatisticsBreakdown;

class StatisticsApi
{
    public function __construct(private readonly HttpClient $httpClient)
    {
    }

    /**
     * Get statistics
     */
    public function get(array $params): Statistics
    {
        $response = $this->httpClient->get('/statistics', $params);
        
        return Statistics::fromArray($response['data']);
    }

    /**
     * Get statistics breakdown
     */
    public function breakdown(array $params): StatisticsBreakdown
    {
        $response = $this->httpClient->get('/statistics/breakdown', $params);
        
        return StatisticsBreakdown::fromArray($response['data']);
    }
}