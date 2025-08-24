<?php

namespace Tests\Unit\Models;

use App\Models\CountdownTimeCalculator;
use PHPUnit\Framework\TestCase;

class CountdownTimeCalculatorTest extends TestCase
{
    private CountdownTimeCalculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new CountdownTimeCalculator();
    }

    public function testCalculateTimeRemainingForFutureDate()
    {
        $targetDate = date('Y-m-d H:i:s', strtotime('+2 days +3 hours +30 minutes +45 seconds'));
        $timeRemaining = $this->calculator->calculateTimeRemaining($targetDate);
        
        $this->assertIsInt($timeRemaining['total']);
        $this->assertGreaterThan(0, $timeRemaining['total']);
        $this->assertEquals(2, $timeRemaining['days']);
        $this->assertEquals(3, $timeRemaining['hours']);
        $this->assertEquals(30, $timeRemaining['minutes']);
        $this->assertEquals(45, $timeRemaining['seconds']);
    }

    public function testCalculateTimeRemainingForPastDate()
    {
        $targetDate = date('Y-m-d H:i:s', strtotime('-1 day'));
        $timeRemaining = $this->calculator->calculateTimeRemaining($targetDate);
        
        $this->assertEquals(0, $timeRemaining['total']);
        $this->assertEquals(0, $timeRemaining['days']);
        $this->assertEquals(0, $timeRemaining['hours']);
        $this->assertEquals(0, $timeRemaining['minutes']);
        $this->assertEquals(0, $timeRemaining['seconds']);
    }

    public function testCalculateTimeRemainingForCurrentDate()
    {
        $targetDate = date('Y-m-d H:i:s');
        $timeRemaining = $this->calculator->calculateTimeRemaining($targetDate);
        
        $this->assertEquals(0, $timeRemaining['total']);
        $this->assertEquals(0, $timeRemaining['days']);
        $this->assertEquals(0, $timeRemaining['hours']);
        $this->assertEquals(0, $timeRemaining['minutes']);
        $this->assertEquals(0, $timeRemaining['seconds']);
    }

    public function testFormatTimeRemainingWithDays()
    {
        $timeRemaining = [
            'total' => 172800, // 2 days
            'days' => 2,
            'hours' => 5,
            'minutes' => 30,
            'seconds' => 15
        ];
        
        $formatted = $this->calculator->formatTimeRemaining($timeRemaining);
        $this->assertEquals('2d 5h 30m', $formatted);
    }

    public function testFormatTimeRemainingWithHoursOnly()
    {
        $timeRemaining = [
            'total' => 19800, // 5.5 hours
            'days' => 0,
            'hours' => 5,
            'minutes' => 30,
            'seconds' => 15
        ];
        
        $formatted = $this->calculator->formatTimeRemaining($timeRemaining);
        $this->assertEquals('5h 30m 15s', $formatted);
    }

    public function testFormatTimeRemainingWithMinutesOnly()
    {
        $timeRemaining = [
            'total' => 1815, // 30.25 minutes
            'days' => 0,
            'hours' => 0,
            'minutes' => 30,
            'seconds' => 15
        ];
        
        $formatted = $this->calculator->formatTimeRemaining($timeRemaining);
        $this->assertEquals('30m 15s', $formatted);
    }

    public function testFormatTimeRemainingWithSecondsOnly()
    {
        $timeRemaining = [
            'total' => 45,
            'days' => 0,
            'hours' => 0,
            'minutes' => 0,
            'seconds' => 45
        ];
        
        $formatted = $this->calculator->formatTimeRemaining($timeRemaining);
        $this->assertEquals('45s', $formatted);
    }

    public function testFormatTimeRemainingWithZeroTime()
    {
        $timeRemaining = [
            'total' => 0,
            'days' => 0,
            'hours' => 0,
            'minutes' => 0,
            'seconds' => 0
        ];
        
        $formatted = $this->calculator->formatTimeRemaining($timeRemaining);
        $this->assertEquals('0s', $formatted);
    }

    public function testIsExpiredForPastDate()
    {
        $targetDate = date('Y-m-d H:i:s', strtotime('-1 day'));
        $this->assertTrue($this->calculator->isExpired($targetDate));
    }

    public function testIsExpiredForCurrentDate()
    {
        $targetDate = date('Y-m-d H:i:s');
        $this->assertTrue($this->calculator->isExpired($targetDate));
    }

    public function testIsExpiredForFutureDate()
    {
        $targetDate = date('Y-m-d H:i:s', strtotime('+1 day'));
        $this->assertFalse($this->calculator->isExpired($targetDate));
    }

    public function testGetFormattedTimeRemainingForFutureDate()
    {
        $targetDate = date('Y-m-d H:i:s', strtotime('+2 days +3 hours +30 minutes'));
        $formatted = $this->calculator->getFormattedTimeRemaining($targetDate);
        
        $this->assertEquals('2d 3h 30m', $formatted);
    }

    public function testGetFormattedTimeRemainingForExpiredDate()
    {
        $targetDate = date('Y-m-d H:i:s', strtotime('-1 day'));
        $formatted = $this->calculator->getFormattedTimeRemaining($targetDate);
        
        $this->assertEquals('0s', $formatted);
    }

    public function testPluralize()
    {
        $this->assertEquals('1 day', $this->calculator->pluralize(1, 'day'));
        $this->assertEquals('2 days', $this->calculator->pluralize(2, 'day'));
        $this->assertEquals('0 days', $this->calculator->pluralize(0, 'day'));
        $this->assertEquals('1 hour', $this->calculator->pluralize(1, 'hour'));
        $this->assertEquals('5 hours', $this->calculator->pluralize(5, 'hour'));
    }
}
