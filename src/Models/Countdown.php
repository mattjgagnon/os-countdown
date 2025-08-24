<?php

namespace App\Models;

class Countdown
{
    private string $id;
    private string $title;
    private string $description;
    private string $targetDate;

    public function __construct(string $title, string $description, string $targetDate)
    {
        $this->validateTargetDate($targetDate);
        
        $this->id = uniqid();
        $this->title = $title;
        $this->description = $description;
        $this->targetDate = $targetDate;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getTargetDate(): string
    {
        return $this->targetDate;
    }

    public function getId(): string
    {
        return $this->id;
    }

    private function validateTargetDate(string $targetDate): void
    {
        $targetTimestamp = strtotime($targetDate);
        $currentTimestamp = time();
        
        if ($targetTimestamp <= $currentTimestamp) {
            throw new \InvalidArgumentException('Target date must be in the future');
        }
    }

    public function getTimeRemaining(): array
    {
        $targetTimestamp = strtotime($this->targetDate);
        $currentTimestamp = time();
        $difference = $targetTimestamp - $currentTimestamp;
        
        $days = (int) floor($difference / (24 * 60 * 60));
        $hours = (int) floor(($difference % (24 * 60 * 60)) / (60 * 60));
        $minutes = (int) floor(($difference % (60 * 60)) / 60);
        $seconds = (int) ($difference % 60);
        
        return [
            'days' => $days,
            'hours' => $hours,
            'minutes' => $minutes,
            'seconds' => $seconds
        ];
    }
}
