<?php

namespace GitHubTest\TP7;

use PHPUnit\Framework\TestCase;

class DatabaseServiceTest extends TestCase
{
    public function testGetConnectionString()
    {
        $service = new DatabaseService();
        $connectionString = $service->getConnectionString();
        $this->assertStringContainsString('mysql:host=', $connectionString);
        $this->assertStringContainsString('dbname=', $connectionString);
    }

    public function testGetCredentials()
    {
        $service = new DatabaseService();
        $credentials = $service->getCredentials();
        $this->assertArrayHasKey('username', $credentials);
        $this->assertArrayHasKey('password', $credentials);
    }
}
