<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\CheckoutDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Order\CheckoutRequest;
use App\Http\Requests\Api\V1\Order\IndexOrderRequest;
use App\Http\Resources\OrderResource;
use App\Http\Responses\ApiResponse;
use App\Models\Customer;
use App\Services\Order\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
    ) {}

    public function checkout(CheckoutRequest $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user();

        $order = $this->orderService->checkout(
            $customer,
            CheckoutDTO::fromArray($request->validated()),
        );

        return ApiResponse::success(new OrderResource($order), 'Order placed successfully.', 201);
    }

    public function index(IndexOrderRequest $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user();

        $paginator = $this->orderService->paginateForCustomer(
            $customer->id,
            $request->filters(),
            $request->perPage(),
        );

        return ApiResponse::paginated(
            $paginator,
            OrderResource::collection($paginator),
        );
    }

    public function show(Request $request, string $orderNumber): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user();

        $order = $this->orderService->findByOrderNumber($customer->id, $orderNumber);

        if ($order === null) {
            return ApiResponse::error('Order not found.', 404);
        }

        return ApiResponse::success(new OrderResource($order));
    }
}
