<?php

namespace Platio\Sdk\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Platio\Sdk\Config;

class ConfigTest extends TestCase
{
    public function test_config_creation(): void
    {
        $config = new Config('test-token', 'https://example.com', 60);
        
        $this->assertEquals('https://example.com', $config->baseUrl);
        $this->assertEquals('test-token', $config->token);
        $this->assertEquals(60, $config->timeout);
    }

    public function test_config_defaults(): void
    {
        $config = new Config(token: 'test-token');
        
        $this->assertEquals('https://platio.by/api/v3', $config->baseUrl);
        $this->assertEquals('test-token', $config->token);
        $this->assertEquals(30, $config->timeout);
    }
}