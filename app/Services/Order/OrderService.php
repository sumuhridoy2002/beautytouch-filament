<?php

namespace App\Services\Order;

use App\Contracts\Repositories\CartRepositoryInterface;
use App\Contracts\Repositories\OrderItemRepositoryInterface;
use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Contracts\Repositories\SettingRepositoryInterface;
use App\DTOs\CheckoutDTO;
use App\DTOs\UpdateOrderStatusDTO;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\SettingKey;
use App\Exceptions\InvalidOrderTransitionException;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class OrderService
{
    public function __construct(
        private readonly OrderRepositoryInterface $orderRepository,
        private readonly OrderItemRepositoryInterface $orderItemRepository,
        private readonly CartRepositoryInterface $cartRepository,
        private readonly SettingRepositoryInterface $settingRepository,
        private readonly InventoryService $inventoryService,
    ) {}

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->orderRepository->paginate($filters, $perPage);
    }

    public function paginateForCustomer(int $customerId, array $filters, int $perPage): LengthAwarePaginator
    {
        $filters['customer_id'] = $customerId;

        return $this->paginate($filters, $perPage);
    }

    public function findByOrderNumber(int $customerId, string $orderNumber): ?Order
    {
        $order = $this->orderRepository->findByOrderNumber($orderNumber);

        if ($order === null || $order->customer_id !== $customerId) {
            return null;
        }

        return $order;
    }

    public function findById(int $id): ?Order
    {
        return $this->orderRepository->findById($id);
    }

    public function checkout(Customer $customer, CheckoutDTO $dto): Order
    {
        $cart = $this->cartRepository->findOrCreateForCustomer($customer->id);
        $cart = $this->cartRepository->findWithItems($cart->id);

        if ($cart === null || $cart->items->isEmpty()) {
            throw new InvalidArgumentException('Cart is empty.');
        }

        return DB::transaction(function () use ($customer, $dto, $cart): Order {
            $subtotal = '0.00';

            $orderItems = [];

            foreach ($cart->items as $cartItem) {
                $itemSubtotal = bcmul((string) $cartItem->price_snapshot, (string) $cartItem->quantity, 2);
                $subtotal = bcadd($subtotal, $itemSubtotal, 2);

                $product = $cartItem->product;

                $orderItems[] = [
                    'product_id' => $cartItem->product_id,
                    'product_name_snapshot' => $product?->name ?? '',
                    'product_sku_snapshot' => $product?->sku ?? '',
                    'price_snapshot' => $cartItem->price_snapshot,
                    'quantity' => $cartItem->quantity,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $deliveryCharge = $this->getDeliveryCharge();
            $discount = '0.00';
            $total = bcadd(bcsub($subtotal, $discount, 2), $deliveryCharge, 2);

            $order = $this->orderRepository->create([
                'customer_id' => $customer->id,
                'order_number' => $this->generateOrderNumber(),
                'subtotal' => $subtotal,
                'delivery_charge' => $deliveryCharge,
                'discount' => $discount,
                'total' => $total,
                'status' => OrderStatus::Pending,
                'payment_method' => $dto->paymentMethod,
                'payment_status' => PaymentStatus::Pending,
                'phone' => $dto->phone,
                'address' => $dto->address,
                'notes' => $dto->notes,
            ]);

            $this->orderItemRepository->createMany($order->id, $orderItems);
            $this->cartRepository->clear($cart->id);

            return $this->orderRepository->findById($order->id) ?? $order;
        });
    }

    public function updateStatus(int $orderId, UpdateOrderStatusDTO $dto): ?Order
    {
        $order = $this->orderRepository->findById($orderId);

        if ($order === null) {
            return null;
        }

        $currentStatus = $order->status;
        $newStatus = $dto->status;

        if (! $currentStatus->canTransitionTo($newStatus)) {
            throw new InvalidOrderTransitionException(
                "Cannot transition order from [{$currentStatus->value}] to [{$newStatus->value}].",
            );
        }

        return DB::transaction(function () use ($order, $orderId, $dto, $currentStatus, $newStatus): Order {
            if ($newStatus === OrderStatus::Confirmed && $currentStatus === OrderStatus::Pending) {
                $this->inventoryService->deductStock($order);
            }

            if ($newStatus === OrderStatus::Cancelled && $this->shouldRestoreStock($currentStatus)) {
                $this->inventoryService->restoreStock($order);
            }

            $this->orderRepository->updateStatus($orderId, $newStatus);

            if ($dto->paymentStatus !== null) {
                $order->update(['payment_status' => $dto->paymentStatus]);
            }

            return $this->orderRepository->findById($orderId) ?? $order;
        });
    }

    private function generateOrderNumber(): string
    {
        $date = now()->format('Ymd');
        $sequence = $this->orderRepository->getTodayOrderCount() + 1;

        return sprintf('BT-%s-%04d', $date, $sequence);
    }

    private function getDeliveryCharge(): string
    {
        $setting = $this->settingRepository->getByKey(SettingKey::DeliveryCharge->value);

        return $setting?->value ?? '0.00';
    }

    private function shouldRestoreStock(OrderStatus $currentStatus): bool
    {
        return in_array($currentStatus, [
            OrderStatus::Confirmed,
            OrderStatus::Processing,
            OrderStatus::Shipped,
            OrderStatus::Delivered,
        ], true);
    }
}
