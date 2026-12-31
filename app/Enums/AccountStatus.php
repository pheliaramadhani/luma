<?php

namespace App\Enums;

/**
 * Account status LUMA. Account nonaktif tidak boleh mengakses area terautentikasi.
 */
enum AccountStatus: string
{
    case Active = 'active';
    case Suspended = 'suspended';
    case Deactivated = 'deactivated';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Suspended => 'Suspended',
            self::Deactivated => 'Deactivated',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Active => 'Account can log in and use all features.',
            self::Suspended => 'Account is temporarily blocked by the administrator.',
            self::Deactivated => 'Account is deactivated and cannot be used.',
        };
    }

    public function isActive(): bool
    {
        return $this === self::Active;
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
