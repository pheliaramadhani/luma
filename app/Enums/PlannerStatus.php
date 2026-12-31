<?php

namespace App\Enums;

/**
 * Status study plans pada Study Planner.
 */
enum PlannerStatus: string
{
    case Planned = 'planned';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Planned => 'Planned',
            self::Completed => 'Completed',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Planned => 'badge badge-warning',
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
