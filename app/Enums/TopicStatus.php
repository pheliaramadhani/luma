<?php

namespace App\Enums;

/**
 * Status pembelajaran sebuah topics.
 * Status "completed" menjadi sumber perhitungan progres akademik.
 */
enum TopicStatus: string
{
    case NotStarted = 'not_started';
    case InProgress = 'in_progress';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::NotStarted => 'Not Started',
            self::InProgress => 'In Progress',
            self::Completed => 'Completed',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::NotStarted => 'badge',
            self::InProgress => 'badge badge-warning',
            self::Completed => 'badge badge-success',
        };
    }

    public function isCompleted(): bool
    {
        return $this === self::Completed;
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
