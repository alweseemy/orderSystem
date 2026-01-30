<?php
/**
 * Created by PhpStorm.
 * User: SAMA
 * Date: 1/30/2026
 * Time: 5:12 PM
 */

namespace App\Core\Payments\Webhooks\Handlers;

use App\Core\Payments\Webhooks\Contracts\WebhookHandlerInterface;
use App\Core\Payments\Webhooks\Contracts\WebhookParsedDto;
use Illuminate\Http\Request;

class StripeWebhookHandler implements WebhookHandlerInterface
{
    public function verify(Request $request): void
    {

    }

    public function parse(Request $request): WebhookParsedDto
    {
        $data = $request->all();

        // demo  (adjust per gateway payload)
        $providerPaymentId = $data['data']['object']['id'] ?? null;
        $eventType = $data['type'] ?? null;

        $status = match ($eventType) {
        'payment_intent.succeeded' => 'paid',
            'payment_intent.payment_failed' => 'failed',
            default => 'pending',
        };

        return new WebhookParsedDto($providerPaymentId, $status, $data);
    }
}
