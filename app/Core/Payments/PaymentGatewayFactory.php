<?php

/**
 * Created by PhpStorm.
 * User: SAMA
 * Date: 1/30/2026
 * Time: 3:35 PM
 */

namespace App\Core\Payments;

use App\Core\Payments\Contracts\PaymentGatewayInterface;
use App\Core\Payments\Gateways\PaypalGateway;
use App\Core\Payments\Gateways\StripeGateway;
use InvalidArgumentException;

final class PaymentGatewayFactory
{
    public static function make(string $gateway): PaymentGatewayInterface
    {
        return match ($gateway) {
        'stripe' => new StripeGateway(),
            'paypal' => new PaypalGateway(),
            default => throw new InvalidArgumentException('Unsupported gateway'),
        };
    }
}
