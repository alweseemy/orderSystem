<?php

namespace App\Core\Enums;

enum OrderEnum: string
{
    case PENDING  = 'pending';
    case CONFIRMED  = 'confirmed';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => __('pending'),
            self::CONFIRMED => __('Confirmed'),
            self::CANCELLED => __('Canceled'),
        };
    }
}

