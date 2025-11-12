<?php

namespace GitHubTest\TP8;

use PHPUnit\Framework\TestCase;

class MathServiceTest extends TestCase
{
    public function testAdd()
    {
        $service = new MathService();
        $this->assertEquals(5, $service->add(2, 3));
    }

    public function testDivide()
    {
        $service = new MathService();
        $this->assertEquals(2.5, $service->divide(5, 2));
    }

    public function testDivideByZero()
    {
        $service = new MathService();
        $this->expectException(\InvalidArgumentException::class);
        $service->divide(5, 0);
    }
}
