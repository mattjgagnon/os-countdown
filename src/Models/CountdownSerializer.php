<?php

namespace App\Models;

class CountdownSerializer
{
    public function serialize(Countdown $countdown): string
    {
        $data = [
            'id' => $countdown->getId(),
            'title' => $countdown->getTitle(),
            'description' => $countdown->getDescription(),
            'target_date' => $countdown->getTargetDate(),
            'created_at' => $countdown->getCreatedAt(),
            'updated_at' => $countdown->getUpdatedAt()
        ];

        return json_encode($data);
    }

    public function serializeArray(array $countdowns): string
    {
        $data = array_map(function (Countdown $countdown) {
            return [
                'id' => $countdown->getId(),
                'title' => $countdown->getTitle(),
                'description' => $countdown->getDescription(),
                'target_date' => $countdown->getTargetDate(),
                'created_at' => $countdown->getCreatedAt(),
                'updated_at' => $countdown->getUpdatedAt()
            ];
        }, $countdowns);

        return json_encode($data);
    }

    public function deserialize(string $json): Countdown
    {
        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \InvalidArgumentException('Invalid JSON format');
        }

        $requiredFields = ['id', 'title', 'target_date', 'created_at', 'updated_at'];
        $missingFields = [];

        foreach ($requiredFields as $field) {
            if (!isset($data[$field])) {
                $missingFields[] = $field;
            }
        }

        if (!empty($missingFields)) {
            throw new \InvalidArgumentException('Missing required fields: ' . implode(', ', $missingFields));
        }

        return new Countdown(
            $data['id'],
            $data['title'],
            $data['description'] ?? '',
            $data['target_date'],
            $data['created_at'],
            $data['updated_at']
        );
    }

    public function deserializeArray(string $json): array
    {
        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \InvalidArgumentException('Invalid JSON format');
        }

        if (!is_array($data)) {
            throw new \InvalidArgumentException('Expected array of countdowns');
        }

        $countdowns = [];
        foreach ($data as $countdownData) {
            $countdowns[] = $this->deserialize(json_encode($countdownData));
        }

        return $countdowns;
    }
}
