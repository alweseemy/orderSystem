<?php

namespace App\Core\Services\Payment;

use App\Core\Enums\OrderEnum;
use App\Core\Enums\PaymentEnum;
use App\Core\Payments\PaymentGatewayFactory;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function pay(Order $order, string $gateway, ?string $idempotencyKey = null, string $currency = 'USD'): Payment
    {
        if ($order->status !== OrderEnum::CONFIRMED) {
            throw new \Exception('Order must be confirmed before payment');
        }

        return DB::transaction(function () use ($order, $gateway, $idempotencyKey, $currency) {

            if ($idempotencyKey) {
                $existing = $order->payments()
                    ->where('idempotency_key', $idempotencyKey)
                    ->latest()
                    ->first();

                if ($existing) {
                    return $existing;
                }
            }

            $payment = Payment::create([
                'order_id' => $order->id,
                'gateway' => $gateway,
                'amount' => $order->total_amount,
                'currency' => strtoupper($currency),
                'idempotency_key' => $idempotencyKey,
                'request_payload' => [
                    'order_id' => $order->id,
                    'amount' => $order->total_amount,
                    'currency' => strtoupper($currency),
                ],
            ]);

            $gatewayDriver = PaymentGatewayFactory::make($gateway);
            $result = $gatewayDriver->charge($order, $payment);

            $payment->update([
                'status' => $result->success ? PaymentEnum::PAID : PaymentEnum::FAILED,
                'provider_payment_id' => $result->providerPaymentId,
                'provider_reference' => $result->providerReference,
                'failure_reason' => $result->failureReason,
                'response_payload' => $result->responsePayload,
                'paid_at' => $result->success ? now() : null,
            ]);

            return $payment->refresh();
        });
    }
}
