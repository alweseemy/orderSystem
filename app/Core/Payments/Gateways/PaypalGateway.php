<?php
/**
 * Created by PhpStorm.
 * User: SAMA
 * Date: 1/30/2026
 * Time: 3:34 PM
 */

namespace App\Core\Payments\Gateways;

use App\Core\Payments\Contracts\GatewayResult;
use App\Core\Payments\Contracts\PaymentGatewayInterface;
use App\Models\Order;
use App\Models\Payment;

class PaypalGateway implements PaymentGatewayInterface
{
    public function charge(Order $order, Payment $payment): GatewayResult
    {
        return new GatewayResult(
            success: true,
            providerPaymentId: 'pp_' . uniqid(),
            providerReference: 'paypal_ref_' . uniqid(),
            responsePayload: ['message' => 'Paypal demo payment success'],
        );

    }
}
