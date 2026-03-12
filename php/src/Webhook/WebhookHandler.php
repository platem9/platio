<?php

namespace Platio\Sdk\Webhook;

use Platio\Sdk\Model\WebhookPayload;

class WebhookHandler
{
    /**
     * Parse webhook JSON payload
     */
    public function parse(string $json): WebhookPayload
    {
        $data = json_decode($json, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \InvalidArgumentException('Invalid JSON: ' . json_last_error_msg());
        }
        
        return WebhookPayload::fromArray($data);
    }

    /**
     * Parse webhook payload from global input
     */
    public function parseFromGlobals(): WebhookPayload
    {
        $json = file_get_contents('php://input');
        
        if ($json === false) {
            throw new \RuntimeException('Could not read from php://input');
        }
        
        return $this->parse($json);
    }
}