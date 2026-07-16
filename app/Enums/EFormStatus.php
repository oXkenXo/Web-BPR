<?php

declare(strict_types=1);

namespace App\Enums;

enum EFormStatus: string
{
    case PENDING = 'pending';
    case PROCESSED = 'processed';
    case REJECTED = 'rejected';

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Menunggu Diproses',
            self::PROCESSED => 'Telah Diproses',
            self::REJECTED => 'Ditolak',
        };
    }
}
