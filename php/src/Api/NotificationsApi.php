<?php

namespace Platio\Sdk\Api;

use Platio\Sdk\HttpClient;
use Platio\Sdk\Model\Notification;

class NotificationsApi
{
    public function __construct(private readonly HttpClient $httpClient)
    {
    }

    /**
     * Get list of notifications
     *
     * @param array $filters Filters for the notifications list
     * @return array Array with 'items' and 'meta' keys
     */
    public function list(array $filters = []): array
    {
        $response = $this->httpClient->get('/notifications', $filters);
        
        $notifications = array_map(
            fn($data) => Notification::fromArray($data),
            $response['data']['items'] ?? []
        );
        
        return [
            'items' => $notifications,
            'meta' => $response['data']['meta'] ?? null
        ];
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(string $id): array
    {
        $response = $this->httpClient->put("/notifications/{$id}/read", []);
        
        return $response;
    }
}