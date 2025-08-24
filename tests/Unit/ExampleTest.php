<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    public function testBasicTest()
    {
        $this->assertTrue(true);
    }

    public function testPhpVersion()
    {
        $this->assertGreaterThanOrEqual('8.3.0', phpversion());
    }
}
