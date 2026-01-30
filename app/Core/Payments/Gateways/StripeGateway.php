<?php
/**
 * Created by PhpStorm.
 * User: SAMA
 * Date: 1/30/2026
 * Time: 3:33 PM
 */

namespace App\Core\Payments\Gateways;

use App\Core\Payments\Contracts\GatewayResult;
use App\Core\Payments\Contracts\PaymentGatewayInterface;
use App\Models\Order;
use App\Models\Payment;

class StripeGateway implements PaymentGatewayInterface
{
    public function charge(Order $order, Payment $payment): GatewayResult
    {
        // TODO: integrate real Stripe later
        return new GatewayResult(
            success: true,
            providerPaymentId: 'pp_' . uniqid(),
            providerReference: 'strip_ref_' . uniqid(),
            responsePayload: ['message' => 'Stripe demo payment success'],
        );
    }
}
