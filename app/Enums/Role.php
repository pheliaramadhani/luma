<?php

namespace App\Enums;

/**
 * Role akun LUMA.
 *
 * Role hanya boleh ditentukan dari sisi server (pendaftaran publik selalu
 * menghasilkan "user", sedangkan "admin" hanya lewat perintah artisan).
 */
enum Role: string
{
    case Admin = 'admin';
    case User = 'user';

    /**
     * Label yang ditampilkan di antarmuka.
     */
    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::User => 'User',
        };
    }

    /**
     * Name route dashboard bawaan untuk peran ini.
     */
    public function dashboardRoute(): string
    {
        return match ($this) {
            self::Admin => 'admin.dashboard',
            self::User => 'dashboard',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
