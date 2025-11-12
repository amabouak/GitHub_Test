<?php

namespace GitHubTest\TP6;

use PHPUnit\Framework\TestCase;

class UserServiceTest extends TestCase
{
    public function testGetUserName()
    {
        $service = new UserService();
        $this->assertEquals('John Doe', $service->getUserName(1));
        $this->assertEquals('Jane Smith', $service->getUserName(2));
        $this->assertEquals('Unknown User', $service->getUserName(999));
    }

    public function testIsValidEmail()
    {
        $service = new UserService();
        $this->assertTrue($service->isValidEmail('test@example.com'));
        $this->assertFalse($service->isValidEmail('invalid-email'));
    }
}
