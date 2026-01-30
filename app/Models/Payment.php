<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Core\Enums\PaymentEnum;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'gateway',
        'status',
        'amount',
        'currency',
        'idempotency_key',
        'provider_payment_id',
        'provider_reference',
        'failure_reason',
        'request_payload',
        'response_payload',
        'webhook_payload',
        'paid_at',
    ];

    protected $casts = [
        'status' => PaymentEnum::class,
        'request_payload' => 'array',
        'response_payload' => 'array',
        'webhook_payload' => 'array',
        'paid_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

