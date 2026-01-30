<?php
/**
 * Created by PhpStorm.
 * User: SAMA
 * Date: 1/30/2026
 * Time: 5:22 PM
 */

namespace App\Core\Payments\Webhooks\Contracts;

use Illuminate\Http\Request;

interface WebhookHandlerInterface
{
    public function verify(Request $request): void;

    /**
     * Return array with:
     * - provider_payment_id (string|null)
     * - status (paid|failed|pending)
     * - payload (array)
     */
    public function parse(Request $request): WebhookParsedDto;
}
