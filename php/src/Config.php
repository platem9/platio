<?php

namespace Platio\Sdk;

/**
 * Configuration class for Platio API client
 */
readonly class Config
{
    public function __construct(
        public string $token,
        public string $baseUrl = 'https://platio.by/api/v3',
        public int $timeout = 30
    ) {
    }
}