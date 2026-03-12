<?php

namespace Platio\Sdk;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException;
use Platio\Sdk\Exception\ApiException;
use Platio\Sdk\Exception\AuthenticationException;
use Platio\Sdk\Exception\ValidationException;

class HttpClient
{
    private Client $client;

    public function __construct(Config $config)
    {
        $this->client = new Client([
            'base_uri' => $config->baseUrl,
            'timeout' => $config->timeout,
            'headers' => [
                'Authorization' => 'Bearer ' . $config->token,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    /**
     * Make a GET request
     */
    public function get(string $path, array $query = []): array
    {
        try {
            $response = $this->client->request('GET', $path, [
                'query' => $query
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (ClientException|ServerException $e) {
            $this->handleException($e);
            // This line will never be reached due to the exception handling above
            return [];
        }
    }

    /**
     * Make a POST request
     */
    public function post(string $path, array $data = []): array
    {
        try {
            $response = $this->client->request('POST', $path, [
                'json' => $data
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (ClientException|ServerException $e) {
            $this->handleException($e);
            // This line will never be reached due to the exception handling above
            return [];
        }
    }

    /**
     * Make a PUT request
     */
    public function put(string $path, array $data = []): array
    {
        try {
            $response = $this->client->request('PUT', $path, [
                'json' => $data
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (ClientException|ServerException $e) {
            $this->handleException($e);
            // This line will never be reached due to the exception handling above
            return [];
        }
    }

    /**
     * Handle HTTP exceptions and convert them to appropriate SDK exceptions
     */
    private function handleException(ClientException|ServerException $e): void
    {
        $response = $e->getResponse();
        $statusCode = $response->getStatusCode();
        $body = $response->getBody()->getContents();
        $data = json_decode($body, true);

        // If the response body is not JSON, use the raw body
        if (json_last_error() !== JSON_ERROR_NONE) {
            $data = ['message' => $body];
        }

        // Add the response data to the exception
        $responseData = [
            'status_code' => $statusCode,
            'response_body' => $data,
        ];

        switch ($statusCode) {
            case 401:
                throw new AuthenticationException(
                    $data['message'] ?? 'Unauthenticated',
                    $statusCode,
                    $e
                );
            case 422:
                throw new ValidationException(
                    $data['message'] ?? 'Validation error',
                    $data['errors'] ?? [],
                    $statusCode,
                    $e
                );
            case 400:
            case 403:
            case 404:
            case 409:
            case 429:
            case 500:
            case 502:
            case 503:
            case 504:
                throw new ApiException(
                    $data['message'] ?? 'API error occurred',
                    $statusCode,
                    $e,
                    $responseData
                );
            default:
                throw new ApiException(
                    $data['message'] ?? 'An error occurred',
                    $statusCode,
                    $e,
                    $responseData
                );
        }
    }
}