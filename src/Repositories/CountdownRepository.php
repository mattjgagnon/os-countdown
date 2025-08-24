<?php

namespace App\Repositories;

use App\Models\Countdown;

interface CountdownRepository
{
    /**
     * Find all countdowns
     * @return Countdown[]
     */
    public function findAll(): array;

    /**
     * Find countdown by ID
     * @param string $id
     * @return Countdown|null
     */
    public function findById(string $id): ?Countdown;

    /**
     * Save countdown (create or update)
     * @param Countdown $countdown
     * @return Countdown
     */
    public function save(Countdown $countdown): Countdown;

    /**
     * Delete countdown by ID
     * @param string $id
     * @return bool
     */
    public function delete(string $id): bool;
}
