<?php

namespace App\Core\Enums;

enum PaymentEnum: string
{
case PENDING = 'pending';
case PAID = 'paid';
case FAILED = 'failed';

    public function label(): string
{
    return match ($this) {
            self::PENDING => __('pending'),
            self::PAID => __('paid'),
            self::FAILED => __('failed'),
        };
    }
}

