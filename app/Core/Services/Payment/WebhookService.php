<?php
/**
 * Created by PhpStorm.
 * User: SAMA
 * Date: 1/30/2026
 * Time: 5:10 PM
 */

namespace App\Core\Services\Payment;

use App\Core\Enums\PaymentEnum;
use App\Core\Payments\Webhooks\WebhookHandlerFactory;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WebhookService
{
    public function handle(string $gateway, Request $request): void
    {
        $handler = WebhookHandlerFactory::make($gateway);

        $handler->verify($request);
        $parsed = $handler->parse($request);

        if (!$parsed->providerPaymentId) {
            return;
        }

        DB::transaction(function () use ($gateway, $parsed) {

            $payment = Payment::query()
                ->where('gateway', $gateway)
                ->where('provider_payment_id', $parsed->providerPaymentId)
                ->first();

            if (!$payment) {
                return;
            }
            $payment->webhook_payload = $parsed->payload;

            if ($payment->status === PaymentEnum::PAID) {
                $payment->save();
                return;
            }

            if ($parsed->status === 'paid') {
                $payment->status = PaymentEnum::PAID;
                $payment->paid_at = now();
                $payment->save();
                return;
            }

            if ($parsed->status === 'failed') {
                $payment->status = PaymentEnum::FAILED;
                $payment->failure_reason = $payment->failure_reason ?? 'Webhook reported failure';
                $payment->save();
                return;
            }
            $payment->save();
        });
    }
}

