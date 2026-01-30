<?php
/**
 * Created by PhpStorm.
 * User: SAMA
 * Date: 1/30/2026
 * Time: 5:09 PM
 */
namespace App\Http\Controllers\Api\V1\WebHook;

use App\Core\Services\Payment\WebhookService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function __construct(
        private readonly WebhookService $webhookService
    ) {}

    public function handle(Request $request, string $gateway): JsonResponse
    {
        $this->webhookService->handle($gateway, $request);

        return response()->json(['ok' => true]);
    }
}
