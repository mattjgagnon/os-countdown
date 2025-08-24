<?php

namespace Tests\Unit\Models;

use App\Models\Countdown;
use PHPUnit\Framework\TestCase;

class CountdownTest extends TestCase
{
    public function testCanCreateCountdownWithAllProperties()
    {
        $countdown = new Countdown(
            'test-id',
            'Test Countdown',
            'Test Description',
            '2025-08-25 15:00:00',
            '2025-08-24 10:00:00',
            '2025-08-24 10:00:00'
        );

        $this->assertEquals('test-id', $countdown->getId());
        $this->assertEquals('Test Countdown', $countdown->getTitle());
        $this->assertEquals('Test Description', $countdown->getDescription());
        $this->assertEquals('2025-08-25 15:00:00', $countdown->getTargetDate());
        $this->assertEquals('2025-08-24 10:00:00', $countdown->getCreatedAt());
        $this->assertEquals('2025-08-24 10:00:00', $countdown->getUpdatedAt());
    }

    public function testCanCreateCountdownWithEmptyDescription()
    {
        $countdown = new Countdown(
            'test-id',
            'Test Countdown',
            '',
            '2025-08-25 15:00:00',
            '2025-08-24 10:00:00',
            '2025-08-24 10:00:00'
        );

        $this->assertEquals('', $countdown->getDescription());
    }

    public function testCanUpdateCountdown()
    {
        $countdown = new Countdown(
            'test-id',
            'Original Title',
            'Original Description',
            '2025-08-25 15:00:00',
            '2025-08-24 10:00:00',
            '2025-08-24 10:00:00'
        );

        $countdown->update('Updated Title', 'Updated Description', '2025-08-26 16:00:00');

        $this->assertEquals('Updated Title', $countdown->getTitle());
        $this->assertEquals('Updated Description', $countdown->getDescription());
        $this->assertEquals('2025-08-26 16:00:00', $countdown->getTargetDate());
        $this->assertEquals('2025-08-24 10:00:00', $countdown->getCreatedAt()); // Should remain unchanged
        $this->assertNotEquals('2025-08-24 10:00:00', $countdown->getUpdatedAt()); // Should be updated
    }

    public function testUpdatePreservesId()
    {
        $countdown = new Countdown(
            'test-id',
            'Original Title',
            'Original Description',
            '2025-08-25 15:00:00',
            '2025-08-24 10:00:00',
            '2025-08-24 10:00:00'
        );

        $countdown->update('Updated Title', 'Updated Description', '2025-08-26 16:00:00');

        $this->assertEquals('test-id', $countdown->getId());
    }
}
