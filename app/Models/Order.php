<?php

namespace App\Models;

use App\Core\Enums\OrderEnum;
use App\Core\Enums\PaymentEnum;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'status',
        'total_amount'
    ];

    protected $casts = [
        'status' => OrderEnum::class,
        'total_amount' => 'decimal:2',
    ];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function paidPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->ofMany([
            'id' => 'max',
        ], function ($q) {
            $q->where('status', PaymentEnum::PAID);
        });
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            // Generate booking_reference if empty
            if (empty($order->order_reference)) {
                $order->order_reference = self::generateOrderNumber();
            }

            // Generate uuid if empty
            if (empty($order->uuid)) {
                $order->uuid = self::generateUuidNumber();
            }
        });
    }

    public function scopeStatus($query, ?string $status)
    {
        if (!$status) return $query;

        return $query->where('status', $status);
    }

    public static function generateOrderNumber(): string
    {
        $prefix = 'OR';
        $timestamp = now()->format('YmdHis');
        $random = mb_strtoupper(Str::random(6));

        return "{$prefix}-{$timestamp}-{$random}";
    }


    public static function generateUuidNumber(): string
    {
        do {
            $uuid = Str::uuid();
            $number = (string) $uuid; // Cast to string
        } while (self::where('uuid', $number)->exists());

        return $number;
    }



}
