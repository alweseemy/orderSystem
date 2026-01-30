<?php
/**
 * Created by PhpStorm.
 * User: SAMA
 * Date: 1/30/2026
 * Time: 3:40 PM
 */
declare(strict_types=1);

namespace App\Http\Controllers\API\V1\User\Payment;

use App\Core\Services\Payment\PaymentService;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\User\Payment\PayOrderRequest;
use App\Http\Resources\Payment\PaymentResource;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Core\Enums\PaymentEnum;

final class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService
    ) {}

    public function pay(PayOrderRequest $request, Order $order): JsonResponse
    {
        return $this->handleRequest(function () use ($request, $order) {

            $alreadyPaid = $order->payments()
                ->where('status', PaymentEnum::PAID)
                ->exists();

            if ($alreadyPaid) {
                throw new \Exception('Order is already paid');
            }
            $payment = $this->paymentService->pay(
                order: $order,
                    gateway: $request->gateway,
                    idempotencyKey: $request->idempotency_key,
                    currency: $request->currency ?? 'USD'
                );

                return $this->sendSuccessResponse(
                    data: new PaymentResource($payment),
                    message: __('Payment processed successfully')
                );
            });
    }

    public function index(Request $request): JsonResponse
    {
        return $this->handleRequest(function () use ($request) {
            $query = Payment::query()
                ->whereHas('order', function ($q) use ($request) {
                    $q->where('user_id', $request->user()->id);
                })
                ->with('order')
                ->latest();

            if ($request->filled('status')) {
                $query->where('status', $request->string('status')->toString());
            }

            if ($request->filled('gateway')) {
                $query->where('gateway', $request->string('gateway')->toString());
            }

            if ($request->filled('order_id')) {
                $query->where('order_id', (int) $request->input('order_id'));
            }

            $payments = $query->paginate($request->input('perPage', 10));

            return $this->sendPaginatedResponse(
                resource: PaymentResource::collection($payments)
                );
            });
    }

    public function show(Request $request, Payment $payment): JsonResponse
    {
        return $this->handleRequest(function () use ($request, $payment) {
            if ($payment->order?->user_id !== $request->user()->id) {
                abort(404);
            }

                return $this->sendSuccessResponse(
                    data: new PaymentResource($payment),
                    message: __('Payment retrieved successfully')
                );
            });
    }
}