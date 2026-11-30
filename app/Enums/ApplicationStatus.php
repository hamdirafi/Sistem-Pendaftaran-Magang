<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case Pending = 'pending';
    case Reviewing = 'reviewing';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu Review',
            self::Reviewing => 'Sedang Diseleksi',
            self::Approved => 'Diterima',
            self::Rejected => 'Ditolak',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Pending => 'badge-warning',
            self::Reviewing => 'badge-info',
            self::Approved => 'badge-success',
            self::Rejected => 'badge-danger',
        };
    }
}
