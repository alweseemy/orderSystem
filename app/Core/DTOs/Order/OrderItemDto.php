<?php

declare(strict_types=1);

namespace App\Core\DTOs\Order;

final class OrderItemDto
{
    public function __construct(
        public readonly string $productName,
        public readonly int $quantity,
        public readonly float $price,
        public readonly ?array $options = null,
    ) {}

    public static function fromArray(array $data): self
    {
    return new self(
        productName: $data['product_name'],
            quantity: (int) $data['quantity'],
            price: (float) $data['price'],
            options: $data['options'] ?? null,
        );
    }

    public function subtotal(): float
    {
        return $this->quantity * $this->price;
    }
}

