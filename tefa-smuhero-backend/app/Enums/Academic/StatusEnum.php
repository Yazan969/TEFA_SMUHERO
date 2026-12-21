<?php

namespace App\Enums\Academic;

enum StatusEnum: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Pending = 'pending';
    case Draft = 'draft';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Aktif',
            self::Inactive => 'Nonaktif',
            self::Approved => 'Disetujui',
            self::Rejected => 'Ditolak',
            self::Pending => 'Ditinjau'
        };
    }
}
