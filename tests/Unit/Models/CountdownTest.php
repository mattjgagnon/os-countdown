<?php

namespace Tests\Unit\Models;

use App\Models\Countdown;
use PHPUnit\Framework\TestCase;

class CountdownTest extends TestCase
{
    public function testCanCreateCountdownWithBasicProperties()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 day'));
        $countdown = new Countdown(
            'Vacation',
            'Trip to Hawaii',
            $futureDate
        );

        $this->assertEquals('Vacation', $countdown->getTitle());
        $this->assertEquals('Trip to Hawaii', $countdown->getDescription());
        $this->assertEquals($futureDate, $countdown->getTargetDate());
    }

    public function testCountdownHasUniqueId()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 day'));
        $countdown = new Countdown(
            'Vacation',
            'Trip to Hawaii',
            $futureDate
        );

        $this->assertNotEmpty($countdown->getId());
        $this->assertIsString($countdown->getId());
        $this->assertGreaterThan(0, strlen($countdown->getId()));
    }

    public function testDifferentCountdownsHaveDifferentIds()
    {
        $futureDate1 = date('Y-m-d H:i:s', strtotime('+1 day'));
        $futureDate2 = date('Y-m-d H:i:s', strtotime('+2 days'));
        $countdown1 = new Countdown('Vacation', 'Trip to Hawaii', $futureDate1);
        $countdown2 = new Countdown('Meeting', 'Team standup', $futureDate2);

        $this->assertNotEquals($countdown1->getId(), $countdown2->getId());
    }

    public function testCanCreateCountdownWithFutureDate()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 day'));
        $countdown = new Countdown('Future Event', 'Something tomorrow', $futureDate);
        
        $this->assertEquals($futureDate, $countdown->getTargetDate());
    }

    public function testThrowsExceptionForPastDate()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Target date must be in the future');
        
        $pastDate = date('Y-m-d H:i:s', strtotime('-1 day'));
        new Countdown('Past Event', 'Something yesterday', $pastDate);
    }

    public function testThrowsExceptionForCurrentDate()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Target date must be in the future');
        
        $currentDate = date('Y-m-d H:i:s');
        new Countdown('Current Event', 'Something now', $currentDate);
    }

    public function testCanCalculateTimeRemaining()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 day +2 hours +30 minutes'));
        $countdown = new Countdown('Future Event', 'Something tomorrow', $futureDate);
        
        $timeRemaining = $countdown->getTimeRemaining();
        
        $this->assertIsArray($timeRemaining);
        $this->assertArrayHasKey('days', $timeRemaining);
        $this->assertArrayHasKey('hours', $timeRemaining);
        $this->assertArrayHasKey('minutes', $timeRemaining);
        $this->assertArrayHasKey('seconds', $timeRemaining);
        
        $this->assertGreaterThanOrEqual(0, $timeRemaining['days']);
        $this->assertGreaterThanOrEqual(0, $timeRemaining['hours']);
        $this->assertGreaterThanOrEqual(0, $timeRemaining['minutes']);
        $this->assertGreaterThanOrEqual(0, $timeRemaining['seconds']);
    }

    public function testTimeRemainingIsAccurate()
    {
        // Create a countdown for 1 day from now
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 day'));
        $countdown = new Countdown('One Day Event', 'Something in a day', $futureDate);
        
        $timeRemaining = $countdown->getTimeRemaining();
        
        // Should be approximately 1 day (allowing for small timing differences)
        $this->assertGreaterThanOrEqual(0, $timeRemaining['days']);
        $this->assertLessThanOrEqual(1, $timeRemaining['days']);
    }

    public function testTimeRemainingReturnsValidValues()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $countdown = new Countdown('One Hour Event', 'Something in an hour', $futureDate);
        
        $timeRemaining = $countdown->getTimeRemaining();
        
        // All values should be non-negative integers
        $this->assertIsInt($timeRemaining['days']);
        $this->assertIsInt($timeRemaining['hours']);
        $this->assertIsInt($timeRemaining['minutes']);
        $this->assertIsInt($timeRemaining['seconds']);
        
        $this->assertGreaterThanOrEqual(0, $timeRemaining['days']);
        $this->assertGreaterThanOrEqual(0, $timeRemaining['hours']);
        $this->assertGreaterThanOrEqual(0, $timeRemaining['minutes']);
        $this->assertGreaterThanOrEqual(0, $timeRemaining['seconds']);
    }
}
