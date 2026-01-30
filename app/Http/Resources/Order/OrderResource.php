<?php

namespace App\Http\Resources\Order;

use App\Http\Resources\User\UserResource;
use App\Models\Order;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read Order $resource
 */
class OrderResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'           => $this->id,
            'uuid'           => $this->uuid,
            'order_reference'=> $this->order_reference ,
            'status'       => $this->status->value,
            'total_amount' => $this->total_amount,
            'created_at'   => $this->created_at?->toDateTimeString(),

            'user' => new UserResource(
        $this->whenLoaded('user')
    ),

            'items' => OrderItemResource::collection(
        $this->whenLoaded('items')
    ),
        ];
    }
}
