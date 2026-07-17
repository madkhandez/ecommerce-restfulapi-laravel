<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;
use App\Jobs\SendOrderConfirmationEmail;

class OrderService
{
    public function __construct(
        protected OrderRepositoryInterface $orderRepository
    ) {}

    public function getUserOrders(int $userId, int $perPage = 15): Paginator
    {
        return $this->orderRepository->getUserOrders($userId, $perPage);
    }

    public function getOrderById(int $id, int $userId, bool $isAdmin = false): ?Order
    {
        $order = $this->orderRepository->find($id);
        
        if ($order && !$isAdmin && $order->user_id !== $userId) {
            throw new HttpException(403, 'Unauthorized access to order');
        }
        
        return $order;
    }

    public function createOrder(int $userId, array $items, array $shippingAddress): Order
    {
        // $items is an array of ['product_id' => '...', 'quantity' => 1]
        $productIds = array_column($items, 'product_id');
        $products = Product::whereIn('_id', $productIds)->get()->keyBy('_id');

        $totalAmount = 0;
        $orderItemsData = [];
        $updates = [];

        foreach ($items as $item) {
            $productId = $item['product_id'];
            $quantity = $item['quantity'];

            if (!$products->has($productId)) {
                throw new HttpException(400, "Product not found: {$productId}");
            }

            $product = $products->get($productId);

            if ($product->stock < $quantity) {
                throw new HttpException(400, "Insufficient stock for product: {$product->name}");
            }

            $price = $product->price;
            $totalAmount += $price * $quantity;

            $orderItemsData[] = [
                'product_id' => $productId,
                'quantity' => $quantity,
                'price' => $price,
            ];

            // Queue the stock update
            $updates[] = [
                'product' => $product,
                'quantity' => $quantity
            ];
        }

        try {
            DB::beginTransaction();

            $order = $this->orderRepository->create([
                'user_id' => $userId,
                'status' => 'pending',
                'total_amount' => $totalAmount,
                'payment_status' => 'unpaid',
                'shipping_address' => $shippingAddress,
            ]);

            foreach ($orderItemsData as $itemData) {
                $order->items()->create($itemData);
            }

            // Execute stock decrements (MongoDB)
            // Note: MongoDB doesn't participate in MySQL transaction. 
            // In a true distributed system, we'd use a saga pattern. 
            // For this portfolio, we do it after MySQL succeeds.
            foreach ($updates as $update) {
                $product = $update['product'];
                // Use decrement to avoid race conditions
                $product->decrement('stock', $update['quantity']);
            }

            DB::commit();

            // Dispatch confirmation email
            SendOrderConfirmationEmail::dispatch($order);

            return $order->load('items');
        } catch (\Exception $e) {
            DB::rollBack();
            throw new HttpException(500, 'Order creation failed: ' . $e->getMessage());
        }
    }

    public function cancelOrder(Order $order): bool
    {
        if ($order->status === 'cancelled') {
            throw new HttpException(400, 'Order is already cancelled');
        }

        if ($order->status !== 'pending') {
            throw new HttpException(400, 'Only pending orders can be cancelled');
        }

        try {
            DB::beginTransaction();

            $this->orderRepository->update($order, ['status' => 'cancelled']);

            // Restore stock in MongoDB
            foreach ($order->items as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->increment('stock', $item->quantity);
                }
            }

            DB::commit();

            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new HttpException(500, 'Order cancellation failed: ' . $e->getMessage());
        }
    }
}
