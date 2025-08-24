<?php

namespace Tests\Unit\Models;

use App\Models\Countdown;
use PHPUnit\Framework\TestCase;

class CountdownTest extends TestCase
{
    public function testCanCreateCountdownWithBasicProperties()
    {
        $countdown = new Countdown(
            'Vacation',
            'Trip to Hawaii',
            '2024-12-25 10:00:00'
        );

        $this->assertEquals('Vacation', $countdown->getTitle());
        $this->assertEquals('Trip to Hawaii', $countdown->getDescription());
        $this->assertEquals('2024-12-25 10:00:00', $countdown->getTargetDate());
    }
}
