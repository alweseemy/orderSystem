<?php

declare(strict_types=1);

namespace App\Http\Controllers\API\V1\User\Order;

use App\Core\DTOs\Order\OrderDto;
use App\Core\Enums\OrderEnum;
use App\Core\Services\Order\OrderServices;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\User\Order\OrderRequest;
use App\Http\Requests\API\V1\User\Order\OrderUpdateRequest;
use App\Http\Resources\Order\OrderResource;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final class OrderController extends Controller
{
    public function __construct(private readonly OrderServices $orderServices) {}

    public function index(Request $request): JsonResponse
    {
        return $this->handleRequest(function () {

            $orders = Auth::user()
                ->orders()
                ->when(request()->filled('status'), function ($query) {
                    $query->where('status', request('status'));
                })
                ->with(['items'])
                ->latest('orders.id')
                ->paginate(request('perPage', 10));

            return $this->sendPaginatedResponse(resource: OrderResource::collection($orders));

        });
    }

    public function store(OrderRequest $request): JsonResponse
    {
        return $this->handleRequest(function () use ($request) {

            $dto = OrderDto::fromRequest(
                $request,
                $request->user()
            );
            $order = $this->orderServices->store($dto);
            $order->load(['user', 'items']);
            return $this->sendSuccessResponse(
                data: new OrderResource($order),
                message: __('Order created successfully')
            );
        });
    }


    public function show(Request $request, $id): JsonResponse
    {
        return $this->handleRequest(function () use ($id) {

            $order = Auth::user()
                ->orders()
                ->with(['items'])
                ->find($id);

            if (is_null($order)) {
                return $this->sendNotFoundResponse(__('Order not found'));
            }

            return $this->sendSuccessResponse(
                data: OrderResource::make($order),
                message: __('Order retrieved successfully')
            );

        });
    }


    public function update(OrderUpdateRequest $request, Order $order): JsonResponse
    {
        return $this->handleRequest(function () use ($request, $order) {

            $dto = \App\Core\DTOs\Order\OrderDto::fromRequest($request, $request->user());

            $updated = $this->orderServices->update($order, $dto);

            return $this->sendSuccessResponse(
                data: new OrderResource($updated),
                message: __('Order updated successfully')
            );
        });
    }


    public function confirm(Order $order): JsonResponse
    {
        return $this->handleRequest(function () use ($order) {

            $updated = $this->orderServices->confirm($order);

            return $this->sendSuccessResponse(
                data: new OrderResource($updated),
                message: __('Order confirmed successfully')
            );
        });
    }

    public function cancel(Order $order): JsonResponse
    {
        return $this->handleRequest(function () use ($order) {

            $updated = $this->orderServices->cancel($order);

            return $this->sendSuccessResponse(
                data: new OrderResource($updated),
                message: __('Order cancelled successfully')
            );
        });
    }



    public function destroy(Request $request, Order $order): JsonResponse
    {
        return $this->handleRequest(function () use ($request, $order) {

            $this->orderServices->delete($order, $request->user());

            return $this->sendSuccessResponse(
                message: __('Order deleted successfully')
            );
        });
    }



}
