<?php

namespace App\Models;

class Countdown
{
    private string $title;
    private string $description;
    private string $targetDate;

    public function __construct(string $title, string $description, string $targetDate)
    {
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
}
