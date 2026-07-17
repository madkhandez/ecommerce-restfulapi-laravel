<?php

namespace App\Repositories\Eloquent;

use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Contracts\Pagination\Paginator;

class EloquentOrderRepository implements OrderRepositoryInterface
{
    public function getUserOrders(int $userId, int $perPage = 15): Paginator
    {
        return Order::with('items')->where('user_id', $userId)->latest()->paginate($perPage);
    }

    public function find(int $id): ?Order
    {
        return Order::with('items')->find($id);
    }

    public function create(array $data): Order
    {
        return Order::create($data);
    }

    public function update(Order $order, array $data): bool
    {
        return $order->update($data);
    }
}
