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

    public function testCanConvertToJson()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 day'));
        $countdown = new Countdown('Vacation', 'Trip to Hawaii', $futureDate);
        
        $json = $countdown->toJson();
        
        $this->assertIsString($json);
        $this->assertJson($json);
        
        $data = json_decode($json, true);
        $this->assertIsArray($data);
        $this->assertArrayHasKey('id', $data);
        $this->assertArrayHasKey('title', $data);
        $this->assertArrayHasKey('description', $data);
        $this->assertArrayHasKey('target_date', $data);
    }

    public function testJsonContainsCorrectData()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 day'));
        $countdown = new Countdown('Vacation', 'Trip to Hawaii', $futureDate);
        
        $json = $countdown->toJson();
        $data = json_decode($json, true);
        
        $this->assertEquals($countdown->getId(), $data['id']);
        $this->assertEquals($countdown->getTitle(), $data['title']);
        $this->assertEquals($countdown->getDescription(), $data['description']);
        $this->assertEquals($countdown->getTargetDate(), $data['target_date']);
    }

    public function testCanCreateFromJson()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 day'));
        $originalCountdown = new Countdown('Vacation', 'Trip to Hawaii', $futureDate);
        
        $json = $originalCountdown->toJson();
        $newCountdown = Countdown::fromJson($json);
        
        $this->assertEquals($originalCountdown->getId(), $newCountdown->getId());
        $this->assertEquals($originalCountdown->getTitle(), $newCountdown->getTitle());
        $this->assertEquals($originalCountdown->getDescription(), $newCountdown->getDescription());
        $this->assertEquals($originalCountdown->getTargetDate(), $newCountdown->getTargetDate());
    }

    public function testThrowsExceptionForInvalidJson()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid JSON format');
        
        Countdown::fromJson('invalid json');
    }

    public function testThrowsExceptionForMissingRequiredFields()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Missing required fields');
        
        $incompleteJson = json_encode(['id' => 'test-id']);
        Countdown::fromJson($incompleteJson);
    }

    public function testCountdownHasCreatedTimestamp()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 day'));
        $countdown = new Countdown('Vacation', 'Trip to Hawaii', $futureDate);
        
        $this->assertNotEmpty($countdown->getCreatedAt());
        $this->assertIsString($countdown->getCreatedAt());
        $this->assertGreaterThan(0, strtotime($countdown->getCreatedAt()));
    }

    public function testCountdownHasUpdatedTimestamp()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 day'));
        $countdown = new Countdown('Vacation', 'Trip to Hawaii', $futureDate);
        
        $this->assertNotEmpty($countdown->getUpdatedAt());
        $this->assertIsString($countdown->getUpdatedAt());
        $this->assertGreaterThan(0, strtotime($countdown->getUpdatedAt()));
    }

    public function testCreatedAndUpdatedTimestampsAreInitiallyEqual()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 day'));
        $countdown = new Countdown('Vacation', 'Trip to Hawaii', $futureDate);
        
        $this->assertEquals($countdown->getCreatedAt(), $countdown->getUpdatedAt());
    }

    public function testCanUpdateCountdownAndTrackTimestamp()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 day'));
        $countdown = new Countdown('Vacation', 'Trip to Hawaii', $futureDate);
        
        $originalUpdatedAt = $countdown->getUpdatedAt();
        sleep(1); // Ensure time difference
        
        $countdown->update('New Title', 'New Description', $futureDate);
        
        $this->assertEquals('New Title', $countdown->getTitle());
        $this->assertEquals('New Description', $countdown->getDescription());
        $this->assertNotEquals($originalUpdatedAt, $countdown->getUpdatedAt());
        $this->assertEquals($originalUpdatedAt, $countdown->getCreatedAt()); // Should remain unchanged
    }

    public function testTimestampsAreIncludedInJson()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 day'));
        $countdown = new Countdown('Vacation', 'Trip to Hawaii', $futureDate);
        
        $json = $countdown->toJson();
        $data = json_decode($json, true);
        
        $this->assertArrayHasKey('created_at', $data);
        $this->assertArrayHasKey('updated_at', $data);
        $this->assertEquals($countdown->getCreatedAt(), $data['created_at']);
        $this->assertEquals($countdown->getUpdatedAt(), $data['updated_at']);
    }

    public function testCanCreateFromJsonWithTimestamps()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 day'));
        $originalCountdown = new Countdown('Vacation', 'Trip to Hawaii', $futureDate);
        
        $json = $originalCountdown->toJson();
        $newCountdown = Countdown::fromJson($json);
        
        $this->assertEquals($originalCountdown->getCreatedAt(), $newCountdown->getCreatedAt());
        $this->assertEquals($originalCountdown->getUpdatedAt(), $newCountdown->getUpdatedAt());
    }

    public function testAcceptsValidDateFormat()
    {
        $validDate = date('Y-m-d H:i:s', strtotime('+1 day'));
        $countdown = new Countdown('Valid Date', 'Test with valid format', $validDate);
        
        $this->assertEquals($validDate, $countdown->getTargetDate());
    }

    public function testThrowsExceptionForInvalidDateFormat()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid date format. Expected Y-m-d H:i:s');
        
        new Countdown('Invalid Date', 'Test with invalid format', '25-12-2024 10:30:00');
    }

    public function testThrowsExceptionForDateWithoutTime()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid date format. Expected Y-m-d H:i:s');
        
        new Countdown('Date Only', 'Test with date only', '2024-12-25');
    }

    public function testThrowsExceptionForInvalidDateString()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid date format. Expected Y-m-d H:i:s');
        
        new Countdown('Invalid String', 'Test with invalid string', 'not a date');
    }

    public function testUpdateMethodValidatesDateFormat()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 day'));
        $countdown = new Countdown('Original', 'Original description', $futureDate);
        
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid date format. Expected Y-m-d H:i:s');
        
        $countdown->update('New Title', 'New Description', 'invalid-date-format');
    }

    public function testThrowsExceptionForInvalidDateThatPassesRegex()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid date format. Expected Y-m-d H:i:s');
        
        // This passes the regex but is an invalid date
        new Countdown('Invalid Date', 'Test with invalid date', '2024-13-45 25:70:99');
    }

    public function testCanGetFormattedTimeRemaining()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 day +2 hours +30 minutes'));
        $countdown = new Countdown('Formatted Event', 'Test formatted display', $futureDate);
        
        $formatted = $countdown->getFormattedTimeRemaining();
        
        $this->assertIsString($formatted);
        $this->assertNotEmpty($formatted);
        $this->assertStringContainsString('day', $formatted);
        $this->assertStringContainsString('hour', $formatted);
        $this->assertStringContainsString('minute', $formatted);
    }

    public function testFormattedTimeShowsOnlyRelevantUnits()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+30 minutes'));
        $countdown = new Countdown('Short Event', 'Test short time', $futureDate);
        
        $formatted = $countdown->getFormattedTimeRemaining();
        
        $this->assertStringNotContainsString('day', $formatted);
        $this->assertStringNotContainsString('hour', $formatted);
        $this->assertStringContainsString('minute', $formatted);
    }

    public function testFormattedTimeHandlesZeroValues()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 minute'));
        $countdown = new Countdown('One Minute Event', 'Test one minute', $futureDate);
        
        $formatted = $countdown->getFormattedTimeRemaining();
        
        $this->assertStringNotContainsString('0 day', $formatted);
        $this->assertStringNotContainsString('0 hour', $formatted);
        $this->assertStringContainsString('1 minute', $formatted);
    }

    public function testFormattedTimeHandlesPluralization()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+2 days +3 hours +5 minutes'));
        $countdown = new Countdown('Plural Event', 'Test pluralization', $futureDate);
        
        $formatted = $countdown->getFormattedTimeRemaining();
        
        $this->assertStringContainsString('2 days', $formatted);
        $this->assertStringContainsString('3 hours', $formatted);
        $this->assertStringContainsString('5 minutes', $formatted);
    }

    public function testFormattedTimeShowsSecondsForVeryShortTime()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+45 seconds'));
        $countdown = new Countdown('Seconds Event', 'Test seconds display', $futureDate);
        
        $formatted = $countdown->getFormattedTimeRemaining();
        
        $this->assertStringContainsString('second', $formatted);
        $this->assertStringNotContainsString('minute', $formatted);
    }

    public function testFormattedTimeIsCompact()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 day +1 hour +1 minute'));
        $countdown = new Countdown('Compact Event', 'Test compact format', $futureDate);
        
        $formatted = $countdown->getFormattedTimeRemaining();
        
        // Should be compact, not showing unnecessary zeros
        $this->assertStringContainsString('1 day', $formatted);
        $this->assertStringContainsString('1 hour', $formatted);
        $this->assertStringContainsString('1 minute', $formatted);
        $this->assertStringNotContainsString('0', $formatted);
    }
}
