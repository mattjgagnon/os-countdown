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

    public function __construct(
        string $id,
        string $title,
        string $description,
        string $targetDate,
        string $createdAt,
        string $updatedAt
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->targetDate = $targetDate;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    public function getId(): string
    {
        return $this->id;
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
        $this->title = $title;
        $this->description = $description;
        $this->targetDate = $targetDate;
        $this->updatedAt = date('Y-m-d H:i:s');
    }
}
