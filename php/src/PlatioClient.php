<?php

namespace Platio\Sdk;

use Platio\Sdk\Api\BalancesApi;
use Platio\Sdk\Api\NotificationsApi;
use Platio\Sdk\Api\PaymentsApi;
use Platio\Sdk\Api\PayoutsApi;
use Platio\Sdk\Api\ShopsApi;
use Platio\Sdk\Api\StatisticsApi;

class PlatioClient
{
    private HttpClient $httpClient;
    private ?ShopsApi $shopsApi = null;
    private ?BalancesApi $balancesApi = null;
    private ?PaymentsApi $paymentsApi = null;
    private ?PayoutsApi $payoutsApi = null;
    private ?StatisticsApi $statisticsApi = null;
    private ?NotificationsApi $notificationsApi = null;

    public function __construct(string $token, array $config = [])
    {
        $configObj = new Config(
            $token,
            $config['base_url'] ?? 'https://platio.by/api/v3',
            $config['timeout'] ?? 30
        );

        $this->httpClient = new HttpClient($configObj);
    }

    public function shops(): ShopsApi
    {
        if (!$this->shopsApi) {
            $this->shopsApi = new ShopsApi($this->httpClient);
        }

        return $this->shopsApi;
    }

    public function balances(): BalancesApi
    {
        if (!$this->balancesApi) {
            $this->balancesApi = new BalancesApi($this->httpClient);
        }

        return $this->balancesApi;
    }

    public function payments(): PaymentsApi
    {
        if (!$this->paymentsApi) {
            $this->paymentsApi = new PaymentsApi($this->httpClient);
        }

        return $this->paymentsApi;
    }

    public function payouts(): PayoutsApi
    {
        if (!$this->payoutsApi) {
            $this->payoutsApi = new PayoutsApi($this->httpClient);
        }

        return $this->payoutsApi;
    }

    public function statistics(): StatisticsApi
    {
        if (!$this->statisticsApi) {
            $this->statisticsApi = new StatisticsApi($this->httpClient);
        }

        return $this->statisticsApi;
    }

    public function notifications(): NotificationsApi
    {
        if (!$this->notificationsApi) {
            $this->notificationsApi = new NotificationsApi($this->httpClient);
        }

        return $this->notificationsApi;
    }
}