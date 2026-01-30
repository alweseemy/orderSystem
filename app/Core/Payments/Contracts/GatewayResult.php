<?php
/**
 * Created by PhpStorm.
 * User: SAMA
 * Date: 1/30/2026
 * Time: 3:32 PM
 */
namespace App\Core\Payments\Contracts;

final class GatewayResult
{
    public function __construct(
        public bool $success,
        public ?string $providerPaymentId = null,
        public ?string $providerReference = null,
        public array $responsePayload = [],
        public ?string $failureReason = null,
    ) {}
}
