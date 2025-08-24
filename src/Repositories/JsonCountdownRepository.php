<?php

namespace App\Repositories;

use App\Models\Countdown;
use App\Models\CountdownSerializer;

class JsonCountdownRepository implements CountdownRepository
{
    private string $dataFile;
    private array $countdowns = [];
    private CountdownSerializer $serializer;

    public function __construct(string $dataFile = 'data/countdowns.json')
    {
        $this->dataFile = $dataFile;
        $this->serializer = new CountdownSerializer();
        $this->loadData();
    }

    public function findAll(): array
    {
        return array_values($this->countdowns);
    }

    public function findById(string $id): ?Countdown
    {
        return $this->countdowns[$id] ?? null;
    }

    public function save(Countdown $countdown): Countdown
    {
        $this->countdowns[$countdown->getId()] = $countdown;
        $this->saveData();
        return $countdown;
    }

    public function delete(string $id): bool
    {
        if (isset($this->countdowns[$id])) {
            unset($this->countdowns[$id]);
            $this->saveData();
            return true;
        }
        return false;
    }

    private function loadData(): void
    {
        if (file_exists($this->dataFile)) {
            $data = json_decode(file_get_contents($this->dataFile), true);
            $this->countdowns = [];
            
            if (isset($data['countdowns'])) {
                foreach ($data['countdowns'] as $countdownData) {
                    $countdown = $this->serializer->deserialize(json_encode($countdownData));
                    $this->countdowns[$countdown->getId()] = $countdown;
                }
            }
        }
    }

    private function saveData(): void
    {
        $data = ['countdowns' => []];
        foreach ($this->countdowns as $countdown) {
            $data['countdowns'][] = json_decode($this->serializer->serialize($countdown), true);
        }
        
        $dir = dirname($this->dataFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        
        file_put_contents($this->dataFile, json_encode($data, JSON_PRETTY_PRINT));
    }
}
