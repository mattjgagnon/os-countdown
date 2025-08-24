<?php

namespace App\Models;

class CountdownValidator
{
    public function isValidDateFormat(string $date): bool
    {
        // Check if the date matches the expected format Y-m-d H:i:s
        if (!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $date)) {
            return false;
        }

        // Verify that strtotime can parse the date
        return strtotime($date) !== false;
    }

    public function isFutureDate(string $date): bool
    {
        $targetTime = strtotime($date);
        $currentTime = time();
        
        return $targetTime > $currentTime;
    }

    public function validate(array $data): ValidationResult
    {
        $result = new ValidationResult(true);

        // Validate title
        if (!isset($data['title']) || trim($data['title']) === '') {
            $result->addError('Title is required');
        } elseif (strlen($data['title']) > 255) {
            $result->addError('Title must be 255 characters or less');
        }

        // Validate description (optional but check length if provided)
        if (isset($data['description']) && strlen($data['description']) > 1000) {
            $result->addError('Description must be 1000 characters or less');
        }

        // Validate target_date
        if (!isset($data['target_date'])) {
            $result->addError('Target date is required');
        } elseif (!$this->isValidDateFormat($data['target_date'])) {
            $result->addError('Invalid date format. Expected Y-m-d H:i:s');
        } elseif (!$this->isFutureDate($data['target_date'])) {
            $result->addError('Target date must be in the future');
        }

        return $result;
    }
}
