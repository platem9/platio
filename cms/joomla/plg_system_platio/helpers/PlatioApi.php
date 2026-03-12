<?php

/**
 * @package     Platio Payment Plugin
 * @subpackage  System.platio
 * @author      Platio
 * @copyright   (C) Platio. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Log\Log;
use Joomla\Http\HttpFactory;

/**
 * HTTP client for Platio API v3.
 *
 * Provides methods for interacting with the Platio payment API.
 */
class PlatioApi
{
    /**
     * Base URL of the Platio API.
     *
     * @var string
     */
    private string $apiUrl;

    /**
     * Bearer token for API authentication.
     *
     * @var string
     */
    private string $token;

    /**
     * Whether debug logging is enabled.
     *
     * @var bool
     */
    private bool $debug;

    /**
     * Log category.
     *
     * @var string
     */
    private const LOG_CATEGORY = 'plg_system_platio';

    /**
     * Constructor.
     *
     * @param   string  $apiUrl  Base API URL (e.g. https://platio.by/api/v3).
     * @param   string  $token   Bearer token for authentication.
     * @param   bool    $debug   Enable debug logging.
     */
    public function __construct(string $apiUrl, string $token, bool $debug = false)
    {
        $this->apiUrl = rtrim($apiUrl, '/');
        $this->token  = $token;
        $this->debug  = $debug;
    }

    /**
     * Creates a new payment.
     *
     * @param   array  $data  Payment data (shop_id, amount, currency, description, external_id, etc.).
     *
     * @return  array  API response as associative array.
     *
     * @throws  \RuntimeException  If the API request fails.
     */
    public function createPayment(array $data): array
    {
        return $this->request('POST', '/payments', $data);
    }

    /**
     * Retrieves payment information by ID.
     *
     * @param   int  $id  Payment ID.
     *
     * @return  array  API response as associative array.
     *
     * @throws  \RuntimeException  If the API request fails.
     */
    public function getPayment(int $id): array
    {
        return $this->request('GET', '/payments/' . $id);
    }

    /**
     * Performs an HTTP request to the Platio API.
     *
     * @param   string      $method  HTTP method (GET, POST, etc.).
     * @param   string      $path    API endpoint path (e.g. /payments).
     * @param   array|null  $data    Request body data for POST requests.
     *
     * @return  array  Decoded JSON response.
     *
     * @throws  \RuntimeException  If the request or response processing fails.
     */
    private function request(string $method, string $path, ?array $data = null): array
    {
        $url = $this->apiUrl . $path;

        $headers = [
            'Authorization' => 'Bearer ' . $this->token,
            'Content-Type'  => 'application/json',
            'Accept'        => 'application/json',
        ];

        if ($this->debug) {
            Log::add(
                sprintf('Platio API request: %s %s', $method, $url),
                Log::DEBUG,
                self::LOG_CATEGORY
            );

            if ($data !== null) {
                Log::add(
                    'Platio API request body: ' . json_encode($data, JSON_UNESCAPED_UNICODE),
                    Log::DEBUG,
                    self::LOG_CATEGORY
                );
            }
        }

        try {
            $http = HttpFactory::getHttp();

            $response = match (strtoupper($method)) {
                'GET'  => $http->get($url, $headers),
                'POST' => $http->post(
                    $url,
                    json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                    $headers
                ),
                default => throw new \RuntimeException('Unsupported HTTP method: ' . $method),
            };

            $body = $response->body;

            if ($this->debug) {
                Log::add(
                    sprintf('Platio API response [%d]: %s', $response->code, $body),
                    Log::DEBUG,
                    self::LOG_CATEGORY
                );
            }

            $result = json_decode($body, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \RuntimeException('Invalid JSON response from API: ' . json_last_error_msg());
            }

            if ($response->code >= 400) {
                $errorMsg = $result['message'] ?? ('HTTP error ' . $response->code);
                throw new \RuntimeException('Platio API error: ' . $errorMsg);
            }

            return $result;
        } catch (\RuntimeException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::add(
                'Platio API exception: ' . $e->getMessage(),
                Log::ERROR,
                self::LOG_CATEGORY
            );

            throw new \RuntimeException('Platio API request failed: ' . $e->getMessage(), 0, $e);
        }
    }
}
