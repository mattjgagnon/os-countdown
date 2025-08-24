<?php

namespace App\Models;

class Countdown
{
    private string $id;
    private string $title;
    private string $description;
    private string $targetDate;
    private string $createdAt;
    private string $updatedAt;

    public function __construct(string $title, string $description, string $targetDate)
    {
        $this->validateTargetDate($targetDate);
        
        $this->id = uniqid();
        $this->title = $title;
        $this->description = $description;
        $this->targetDate = $targetDate;
        $this->createdAt = date('Y-m-d H:i:s');
        $this->updatedAt = date('Y-m-d H:i:s');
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

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): string
    {
        return $this->updatedAt;
    }

    public function update(string $title, string $description, string $targetDate): void
    {
        $this->validateTargetDate($targetDate);
        
        $this->title = $title;
        $this->description = $description;
        $this->targetDate = $targetDate;
        $this->updatedAt = date('Y-m-d H:i:s');
    }

    private function validateTargetDate(string $targetDate): void
    {
        $this->validateDateFormat($targetDate);
        
        $targetTimestamp = strtotime($targetDate);
        $currentTimestamp = time();
        
        if ($targetTimestamp <= $currentTimestamp) {
            throw new \InvalidArgumentException('Target date must be in the future');
        }
    }

    private function validateDateFormat(string $date): void
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $date)) {
            throw new \InvalidArgumentException('Invalid date format. Expected Y-m-d H:i:s');
        }
        
        $timestamp = strtotime($date);
        if ($timestamp === false) {
            throw new \InvalidArgumentException('Invalid date format. Expected Y-m-d H:i:s');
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

    public function getFormattedTimeRemaining(): string
    {
        $timeRemaining = $this->getTimeRemaining();
        $parts = [];
        
        if ($timeRemaining['days'] > 0) {
            $parts[] = $timeRemaining['days'] . ' ' . $this->pluralize('day', $timeRemaining['days']);
        }
        
        if ($timeRemaining['hours'] > 0) {
            $parts[] = $timeRemaining['hours'] . ' ' . $this->pluralize('hour', $timeRemaining['hours']);
        }
        
        if ($timeRemaining['minutes'] > 0) {
            $parts[] = $timeRemaining['minutes'] . ' ' . $this->pluralize('minute', $timeRemaining['minutes']);
        }
        
        if ($timeRemaining['seconds'] > 0 && empty($parts)) {
            $parts[] = $timeRemaining['seconds'] . ' ' . $this->pluralize('second', $timeRemaining['seconds']);
        }
        
        return implode(', ', $parts);
    }

    private function pluralize(string $word, int $count): string
    {
        return $count === 1 ? $word : $word . 's';
    }

    public function toJson(): string
    {
        $data = [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'target_date' => $this->targetDate,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt
        ];
        
        return json_encode($data);
    }

    public static function fromJson(string $json): self
    {
        $data = json_decode($json, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \InvalidArgumentException('Invalid JSON format');
        }
        
        if (!isset($data['title'], $data['description'], $data['target_date'])) {
            throw new \InvalidArgumentException('Missing required fields');
        }
        
        $countdown = new self($data['title'], $data['description'], $data['target_date']);
        
        // Set the ID if it exists, otherwise keep the generated one
        if (isset($data['id'])) {
            $countdown->id = $data['id'];
        }
        
        // Set timestamps if they exist, otherwise keep the generated ones
        if (isset($data['created_at'])) {
            $countdown->createdAt = $data['created_at'];
        }
        if (isset($data['updated_at'])) {
            $countdown->updatedAt = $data['updated_at'];
        }
        
        return $countdown;
    }
}
