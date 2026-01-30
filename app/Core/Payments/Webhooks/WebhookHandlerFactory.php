<?php
/**
 * Created by PhpStorm.
 * User: SAMA
 * Date: 1/30/2026
 * Time: 5:14 PM
 */

namespace App\Core\Payments\Webhooks;

use App\Core\Payments\Webhooks\Contracts\WebhookHandlerInterface;
use App\Core\Payments\Webhooks\Handlers\PaypalWebhookHandler;
use App\Core\Payments\Webhooks\Handlers\StripeWebhookHandler;
use InvalidArgumentException;

final class WebhookHandlerFactory
{
    public static function make(string $gateway): WebhookHandlerInterface
    {
        return match ($gateway) {
            'stripe' => new StripeWebhookHandler(),
            'paypal' => new PaypalWebhookHandler(),
            default => throw new InvalidArgumentException('Unsupported gateway'),
        };
    }
}
