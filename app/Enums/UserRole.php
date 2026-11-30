<?php

namespace App\Enums;

enum UserRole: string
{
    case Guest = 'guest';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Guest => 'Guest (Pelamar Magang)',
            self::Admin => 'Administrator',
        };
    }

    public function isAdmin(): bool
    {
        return $this === self::Admin;
    }

    public function isGuest(): bool
    {
        return $this === self::Guest;
    }
}
