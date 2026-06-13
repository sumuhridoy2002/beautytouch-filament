<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\AddCartItemDTO;
use App\DTOs\UpdateCartItemDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Cart\AddCartItemRequest;
use App\Http\Requests\Api\V1\Cart\UpdateCartItemRequest;
use App\Http\Resources\CartResource;
use App\Http\Responses\ApiResponse;
use App\Models\Customer;
use App\Services\Cart\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
    ) {}

    public function show(Request $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user();

        $cart = $this->cartService->getCart($customer);

        return ApiResponse::success(new CartResource($cart));
    }

    public function addItem(AddCartItemRequest $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user();

        $cart = $this->cartService->addItem(
            $customer,
            AddCartItemDTO::fromArray($request->validated()),
        );

        return ApiResponse::success(new CartResource($cart), 'Item added to cart.');
    }

    public function updateItem(UpdateCartItemRequest $request, int $cartItem): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user();

        $cart = $this->cartService->updateItem(
            $customer,
            $cartItem,
            UpdateCartItemDTO::fromArray($request->validated()),
        );

        return ApiResponse::success(new CartResource($cart), 'Cart item updated.');
    }

    public function removeItem(Request $request, int $cartItem): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user();

        $cart = $this->cartService->removeItem($customer, $cartItem);

        return ApiResponse::success(new CartResource($cart), 'Item removed from cart.');
    }

    public function clear(Request $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user();

        $cart = $this->cartService->clearCart($customer);

        return ApiResponse::success(new CartResource($cart), 'Cart cleared.');
    }
}
