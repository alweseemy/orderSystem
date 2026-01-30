<?php
/**
 * Created by PhpStorm.
 * User: SAMA
 * Date: 1/30/2026
 * Time: 5:11 PM
 */

namespace App\Core\Payments\Webhooks\Contracts;

final class WebhookParsedDto
{
    public function __construct(
        public ?string $providerPaymentId,
        public string $status,
        public array $payload = []
    ) {}
}
