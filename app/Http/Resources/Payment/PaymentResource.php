<?php
/**
 * Created by PhpStorm.
 * User: SAMA
 * Date: 1/30/2026
 * Time: 3:38 PM
 */

namespace App\Http\Resources\Payment;

use App\Http\Resources\Order\OrderResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order' => OrderResource::make(
                $this->whenLoaded('order')
            ),
            'gateway' => $this->gateway,
            'status' => $this->status->value,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'provider_payment_id' => $this->provider_payment_id,
            'provider_reference' => $this->provider_reference,
            'failure_reason' => $this->failure_reason,
            'paid_at' => $this->paid_at?->toDateTimeString(),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
