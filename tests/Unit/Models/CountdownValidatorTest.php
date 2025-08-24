<?php

namespace Tests\Unit\Models;

use App\Models\CountdownValidator;
use PHPUnit\Framework\TestCase;

class CountdownValidatorTest extends TestCase
{
    private CountdownValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new CountdownValidator();
    }

    public function testValidatesValidDateFormat()
    {
        $validDate = date('Y-m-d H:i:s', strtotime('+1 day'));
        $this->assertTrue($this->validator->isValidDateFormat($validDate));
    }

    public function testRejectsInvalidDateFormat()
    {
        $invalidDates = [
            'invalid-date',
            '2025-13-45 25:70:99',
            '2025/08/25 15:00:00',
            '25-08-2025 15:00:00',
            '2025-08-25T15:00:00',
            '2025-08-25',
            '15:00:00',
            '',
            'null'
        ];

        foreach ($invalidDates as $invalidDate) {
            $this->assertFalse($this->validator->isValidDateFormat($invalidDate), "Should reject: $invalidDate");
        }
    }

    public function testRejectsDateThatPassesRegexButFailsStrtotime()
    {
        // This date passes the regex pattern but strtotime() returns false
        $invalidDate = '2025-13-45 25:70:99'; // Invalid month, day, hour, minute, second
        $this->assertFalse($this->validator->isValidDateFormat($invalidDate));
    }

    public function testValidatesFutureDate()
    {
        $futureDate = date('Y-m-d H:i:s', strtotime('+1 day'));
        $this->assertTrue($this->validator->isFutureDate($futureDate));
    }

    public function testRejectsPastDate()
    {
        $pastDate = date('Y-m-d H:i:s', strtotime('-1 day'));
        $this->assertFalse($this->validator->isFutureDate($pastDate));
    }

    public function testRejectsCurrentDate()
    {
        $currentDate = date('Y-m-d H:i:s');
        $this->assertFalse($this->validator->isFutureDate($currentDate));
    }

    public function testValidatesCompleteCountdownData()
    {
        $validData = [
            'title' => 'Test Countdown',
            'description' => 'Test Description',
            'target_date' => date('Y-m-d H:i:s', strtotime('+1 day'))
        ];

        $result = $this->validator->validate($validData);
        $this->assertTrue($result->isValid());
        $this->assertEmpty($result->getErrors());
    }

    public function testValidatesCountdownDataWithEmptyDescription()
    {
        $validData = [
            'title' => 'Test Countdown',
            'description' => '',
            'target_date' => date('Y-m-d H:i:s', strtotime('+1 day'))
        ];

        $result = $this->validator->validate($validData);
        $this->assertTrue($result->isValid());
        $this->assertEmpty($result->getErrors());
    }

    public function testRejectsDataWithMissingTitle()
    {
        $invalidData = [
            'description' => 'Test Description',
            'target_date' => date('Y-m-d H:i:s', strtotime('+1 day'))
        ];

        $result = $this->validator->validate($invalidData);
        $this->assertFalse($result->isValid());
        $this->assertContains('Title is required', $result->getErrors());
    }

    public function testRejectsDataWithEmptyTitle()
    {
        $invalidData = [
            'title' => '',
            'description' => 'Test Description',
            'target_date' => date('Y-m-d H:i:s', strtotime('+1 day'))
        ];

        $result = $this->validator->validate($invalidData);
        $this->assertFalse($result->isValid());
        $this->assertContains('Title is required', $result->getErrors());
    }

    public function testRejectsDataWithMissingTargetDate()
    {
        $invalidData = [
            'title' => 'Test Countdown',
            'description' => 'Test Description'
        ];

        $result = $this->validator->validate($invalidData);
        $this->assertFalse($result->isValid());
        $this->assertContains('Target date is required', $result->getErrors());
    }

    public function testRejectsDataWithInvalidDateFormat()
    {
        $invalidData = [
            'title' => 'Test Countdown',
            'description' => 'Test Description',
            'target_date' => 'invalid-date-format'
        ];

        $result = $this->validator->validate($invalidData);
        $this->assertFalse($result->isValid());
        $this->assertContains('Invalid date format. Expected Y-m-d H:i:s', $result->getErrors());
    }

    public function testRejectsDataWithPastDate()
    {
        $invalidData = [
            'title' => 'Test Countdown',
            'description' => 'Test Description',
            'target_date' => date('Y-m-d H:i:s', strtotime('-1 day'))
        ];

        $result = $this->validator->validate($invalidData);
        $this->assertFalse($result->isValid());
        $this->assertContains('Target date must be in the future', $result->getErrors());
    }

    public function testRejectsDataWithCurrentDate()
    {
        $invalidData = [
            'title' => 'Test Countdown',
            'description' => 'Test Description',
            'target_date' => date('Y-m-d H:i:s')
        ];

        $result = $this->validator->validate($invalidData);
        $this->assertFalse($result->isValid());
        $this->assertContains('Target date must be in the future', $result->getErrors());
    }

    public function testReturnsMultipleErrorsForMultipleIssues()
    {
        $invalidData = [
            'title' => '',
            'description' => 'Test Description',
            'target_date' => 'invalid-date'
        ];

        $result = $this->validator->validate($invalidData);
        $this->assertFalse($result->isValid());
        $errors = $result->getErrors();
        $this->assertContains('Title is required', $errors);
        $this->assertContains('Invalid date format. Expected Y-m-d H:i:s', $errors);
        $this->assertCount(2, $errors);
    }

    public function testValidatesTitleLength()
    {
        $longTitle = str_repeat('a', 256); // 256 characters
        $invalidData = [
            'title' => $longTitle,
            'description' => 'Test Description',
            'target_date' => date('Y-m-d H:i:s', strtotime('+1 day'))
        ];

        $result = $this->validator->validate($invalidData);
        $this->assertFalse($result->isValid());
        $this->assertContains('Title must be 255 characters or less', $result->getErrors());
    }

    public function testValidatesDescriptionLength()
    {
        $longDescription = str_repeat('a', 1001); // 1001 characters
        $invalidData = [
            'title' => 'Test Countdown',
            'description' => $longDescription,
            'target_date' => date('Y-m-d H:i:s', strtotime('+1 day'))
        ];

        $result = $this->validator->validate($invalidData);
        $this->assertFalse($result->isValid());
        $this->assertContains('Description must be 1000 characters or less', $result->getErrors());
    }
}
