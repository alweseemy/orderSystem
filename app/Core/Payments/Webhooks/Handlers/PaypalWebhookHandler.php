<?php
/**
 * Created by PhpStorm.
 * User: SAMA
 * Date: 1/30/2026
 * Time: 5:13 PM
 */

namespace App\Core\Payments\Webhooks\Handlers;

use App\Core\Payments\Webhooks\Contracts\WebhookHandlerInterface;
use App\Core\Payments\Webhooks\Contracts\WebhookParsedDto;
use Illuminate\Http\Request;

class PaypalWebhookHandler implements WebhookHandlerInterface
{
    public function verify(Request $request): void
    {

    }

    public function parse(Request $request): WebhookParsedDto
    {
        $data = $request->all();

        $providerPaymentId = $data['resource']['id'] ?? null;
        $eventType = $data['event_type'] ?? null;

        $status = match ($eventType) {
        'PAYMENT.CAPTURE.COMPLETED' => 'paid',
            'PAYMENT.CAPTURE.DENIED', 'PAYMENT.CAPTURE.DECLINED' => 'failed',
            default => 'pending',
        };

        return new WebhookParsedDto($providerPaymentId, $status, $data);
    }
}
