<?php

declare(strict_types=1);

namespace App\Core\Services\Order;

use App\Core\DTOs\Order\OrderDto;
use App\Core\DTOs\Order\OrderItemDto;
use App\Core\Enums\OrderEnum;
use App\Core\Enums\PaymentEnum;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class OrderServices
{



    public function store(OrderDto $dto): Order
    {
        return DB::transaction(function () use ($dto): Order {

            $order = Order::create([
                'user_id' => $dto->user->id,
                'status' => OrderEnum::PENDING,
                'total_amount' => $dto->totalAmount(),
            ]);

            $order->items()->createMany(
                collect($dto->items)->map(fn (OrderItemDto $item) => [
                'product_name' => $item->productName,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'options' => $item->options,
            ])->toArray()
        );

        return $order->load('items');
    });
    }


    public function update(Order $order, OrderDto $dto): Order
    {
        if ($order->user_id !== $dto->user->id) {
            throw new \Exception('Unauthorized');
        }

        if ($order->status !== OrderEnum::PENDING) {
            throw new \Exception('Only pending orders can be updated');
        }

        return DB::transaction(function () use ($order, $dto): Order {

            $order->update([
                'total_amount' => $dto->totalAmount(),
            ]);
            $order->items()->delete();

            $order->items()->createMany(
                collect($dto->items)->map(fn (OrderItemDto $item) => [
                'product_name' => $item->productName,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'options' => $item->options,
            ])->toArray()
        );

        return $order->load(['user', 'items']);
    });
    }


    public function cancel(Order $order): Order
    {
        if (!in_array($order->status, [OrderEnum::PENDING, OrderEnum::CONFIRMED], true)) {
            throw new \Exception('Only pending or confirmed orders can be cancelled');
        }

        $hasPaidPayment = $order->payments()
            ->where('status', PaymentEnum::PAID->value)
            ->exists();

        if ($hasPaidPayment) {
            throw new \Exception('Cannot cancel an order with a paid payment');
        }

        return DB::transaction(function () use ($order) {
            $order->update([
                'status' => OrderEnum::CANCELLED,
            ]);

            return $order->refresh()->load(['user', 'items']);
        });
    }

    public function confirm(Order $order): Order
    {
        if ($order->status !== OrderEnum::PENDING) {
            throw new \Exception('Only pending orders can be confirmed');
        }

        $order->update([
            'status' => OrderEnum::CONFIRMED,
        ]);

        return $order->refresh()->load(['user', 'items']);
    }


    public function delete(Order $order, User $user): void
    {
        if ($order->payments()->exists()) {
            throw new \Exception('Cannot delete order with payments');
        }
        DB::transaction(function () use ($order) {
            $order->items()->delete();
            $order->delete();
        });
    }


}
