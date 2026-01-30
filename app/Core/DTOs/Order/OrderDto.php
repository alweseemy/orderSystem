<?php

declare(strict_types=1);

namespace App\Core\DTOs\Order;
use App\Models\User;

final class OrderDto
{
    public function __construct(
        public readonly User $user,
        public readonly array $items,
    ) {}

    public static function fromRequest($request, User $user): self
    {
        $items = collect($request->items)->map(
        fn (array $item) => OrderItemDto::fromArray($item)
        )->toArray();

        return new self(
            user: $user,
            items: $items,
        );
    }

    public function totalAmount(): float
    {
    return collect($this->items)
        ->sum(fn (OrderItemDto $item) => $item->subtotal());
    }
}
