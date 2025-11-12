<?php

use PHPUnit\Framework\TestCase;
use GithubTest\GithubTest\Greeting;

class GreetingTest extends TestCase
{
    public function testSayHello()
    {
        $greeting = new Greeting();
        $this->assertEquals('Hello, World!', $greeting->sayHello());
    }
}
