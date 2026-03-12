<?php

namespace Platio\Payment\Api;

class PlatioApi
{
    /**
     * Выполнить HTTP-запрос к API Platio.
     *
     * @param string $method HTTP-метод (GET, POST, etc.)
     * @param string $url    Полный URL эндпоинта
     * @param string $token  Bearer-токен для авторизации
     * @param array  $data   Данные запроса (для POST/PUT/PATCH)
     *
     * @return array Декодированный JSON-ответ
     *
     * @throws \RuntimeException При ошибках cURL или API
     */
    public static function request(string $method, string $url, string $token, array $data = []): array
    {
        $ch = curl_init();

        $headers = [
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json',
            'Accept: application/json',
        ];

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $method = strtoupper($method);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data, JSON_UNESCAPED_UNICODE));
        } elseif ($method !== 'GET') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
            if (!empty($data)) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data, JSON_UNESCAPED_UNICODE));
            }
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        $curlErrno = curl_errno($ch);

        curl_close($ch);

        if ($curlErrno !== 0) {
            throw new \RuntimeException(
                sprintf('cURL error [%d]: %s', $curlErrno, $curlError)
            );
        }

        $decoded = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException(
                sprintf('JSON decode error: %s. Response: %s', json_last_error_msg(), $response)
            );
        }

        if ($httpCode >= 400) {
            $errorMessage = $decoded['message'] ?? ($decoded['error'] ?? 'Unknown API error');
            throw new \RuntimeException(
                sprintf('Platio API error [HTTP %d]: %s', $httpCode, $errorMessage)
            );
        }

        return $decoded;
    }
}
