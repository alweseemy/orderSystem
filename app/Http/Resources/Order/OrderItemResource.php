<?php

namespace App\Http\Resources\Order;

use App\Models\OrderItem;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read OrderItem $resource
 */
class OrderItemResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'           => $this->id,
            'product_name' => $this->product_name,
            'quantity'     => $this->quantity,
            'price'        => $this->price,
            'subtotal'     => $this->quantity * $this->price,
            'options'      => $this->options,
        ];
    }
}
