<?php

namespace App\Services\Cart;

use App\Contracts\Repositories\CartItemRepositoryInterface;
use App\Contracts\Repositories\CartRepositoryInterface;
use App\Contracts\Repositories\ProductRepositoryInterface;
use App\DTOs\AddCartItemDTO;
use App\DTOs\UpdateCartItemDTO;
use App\Enums\ProductStatus;
use App\Models\Cart;
use App\Models\Customer;
use App\Services\Catalog\ProductService;
use App\Models\Product;
use InvalidArgumentException;

class CartService
{
    public function __construct(
        private readonly CartRepositoryInterface $cartRepository,
        private readonly CartItemRepositoryInterface $cartItemRepository,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly ProductService $productService,
    ) {}

    public function getCart(Customer $customer): Cart
    {
        return $this->cartRepository->findOrCreateForCustomer($customer->id);
    }

    public function addItem(Customer $customer, AddCartItemDTO $dto): Cart
    {
        $product = $this->productRepository->findById($dto->productId);

        if ($product === null) {
            throw new InvalidArgumentException('Product not found.');
        }

        $this->assertProductAvailable($product, $dto->quantity);

        $cart = $this->cartRepository->findOrCreateForCustomer($customer->id);
        $existingItem = $this->cartItemRepository->findByCartAndProduct($cart->id, $dto->productId);
        $newQuantity = $existingItem !== null
            ? $existingItem->quantity + $dto->quantity
            : $dto->quantity;

        $this->assertProductAvailable($product, $newQuantity);

        $priceSnapshot = $this->productService->getEffectivePrice($product);

        $this->cartItemRepository->upsert(
            $cart->id,
            $dto->productId,
            $newQuantity,
            $priceSnapshot,
        );

        return $this->cartRepository->findWithItems($cart->id) ?? $cart;
    }

    public function updateItem(Customer $customer, int $cartItemId, UpdateCartItemDTO $dto): Cart
    {
        $cartItem = $this->cartItemRepository->findById($cartItemId);

        if ($cartItem === null) {
            throw new InvalidArgumentException('Cart item not found.');
        }

        $cart = $this->cartRepository->findWithItems($cartItem->cart_id);

        if ($cart === null || $cart->customer_id !== $customer->id) {
            throw new InvalidArgumentException('Cart item not found.');
        }

        $product = $this->productRepository->findById($cartItem->product_id);

        if ($product === null) {
            throw new InvalidArgumentException('Product not found.');
        }

        $this->assertProductAvailable($product, $dto->quantity);

        $this->cartItemRepository->updateQuantity($cartItemId, $dto->quantity);

        return $this->cartRepository->findWithItems($cart->id) ?? $cart;
    }

    public function removeItem(Customer $customer, int $cartItemId): Cart
    {
        $cartItem = $this->cartItemRepository->findById($cartItemId);

        if ($cartItem === null) {
            throw new InvalidArgumentException('Cart item not found.');
        }

        $cart = $this->cartRepository->findWithItems($cartItem->cart_id);

        if ($cart === null || $cart->customer_id !== $customer->id) {
            throw new InvalidArgumentException('Cart item not found.');
        }

        $this->cartItemRepository->delete($cartItemId);

        return $this->cartRepository->findWithItems($cart->id) ?? $cart;
    }

    public function clearCart(Customer $customer): Cart
    {
        $cart = $this->cartRepository->findOrCreateForCustomer($customer->id);
        $this->cartRepository->clear($cart->id);

        return $this->cartRepository->findWithItems($cart->id) ?? $cart;
    }

    private function assertProductAvailable(Product $product, int $quantity): void
    {
        if ($product->status !== ProductStatus::Active) {
            throw new InvalidArgumentException('Product is not available for purchase.');
        }

        if ($product->stock_quantity < $quantity) {
            throw new InvalidArgumentException('Insufficient stock for this product.');
        }
    }
}
