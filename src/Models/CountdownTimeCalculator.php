<?php

namespace App\Models;

class CountdownTimeCalculator
{
    public function calculateTimeRemaining(string $targetDate): array
    {
        $now = time();
        $target = strtotime($targetDate);
        $total = $target - $now;

        if ($total <= 0) {
            return [
                'total' => 0,
                'days' => 0,
                'hours' => 0,
                'minutes' => 0,
                'seconds' => 0
            ];
        }

        $days = (int) floor($total / (24 * 60 * 60));
        $hours = (int) floor(($total % (24 * 60 * 60)) / (60 * 60));
        $minutes = (int) floor(($total % (60 * 60)) / 60);
        $seconds = (int) ($total % 60);

        return [
            'total' => $total,
            'days' => $days,
            'hours' => $hours,
            'minutes' => $minutes,
            'seconds' => $seconds
        ];
    }

    public function formatTimeRemaining(array $timeRemaining): string
    {
        if ($timeRemaining['total'] <= 0) {
            return $this->formatZeroTime();
        }

        if ($timeRemaining['days'] > 0) {
            return $this->formatWithDays($timeRemaining);
        }

        if ($timeRemaining['hours'] > 0) {
            return $this->formatWithHours($timeRemaining);
        }

        if ($timeRemaining['minutes'] > 0) {
            return $this->formatWithMinutes($timeRemaining);
        }

        return $this->formatWithSeconds($timeRemaining);
    }

    private function formatZeroTime(): string
    {
        return '0s';
    }

    private function formatWithDays(array $timeRemaining): string
    {
        return $timeRemaining['days'] . 'd ' . $timeRemaining['hours'] . 'h ' . $timeRemaining['minutes'] . 'm';
    }

    private function formatWithHours(array $timeRemaining): string
    {
        return $timeRemaining['hours'] . 'h ' . $timeRemaining['minutes'] . 'm ' . $timeRemaining['seconds'] . 's';
    }

    private function formatWithMinutes(array $timeRemaining): string
    {
        return $timeRemaining['minutes'] . 'm ' . $timeRemaining['seconds'] . 's';
    }

    private function formatWithSeconds(array $timeRemaining): string
    {
        return $timeRemaining['seconds'] . 's';
    }

    public function isExpired(string $targetDate): bool
    {
        $timeRemaining = $this->calculateTimeRemaining($targetDate);
        return $timeRemaining['total'] <= 0;
    }

    public function getFormattedTimeRemaining(string $targetDate): string
    {
        $timeRemaining = $this->calculateTimeRemaining($targetDate);
        return $this->formatTimeRemaining($timeRemaining);
    }

    public function pluralize(int $count, string $singular): string
    {
        if ($count === 1) {
            return $count . ' ' . $singular;
        }
        return $count . ' ' . $singular . 's';
    }
}
