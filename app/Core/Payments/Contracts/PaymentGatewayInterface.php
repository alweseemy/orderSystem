<?php
/**
 * Created by PhpStorm.
 * User: SAMA
 * Date: 1/30/2026
 * Time: 3:32 PM
 */

namespace App\Core\Payments\Contracts;

use App\Models\Order;
use App\Models\Payment;

interface PaymentGatewayInterface
{
    /**
     * Execute payment attempt.
     * Return data that should be saved on Payment row.
     */
    public function charge(Order $order, Payment $payment): GatewayResult;
}
