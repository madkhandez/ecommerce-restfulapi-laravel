<?php

namespace App\Repositories\Contracts;

use App\Models\Order;
use Illuminate\Contracts\Pagination\Paginator;

interface OrderRepositoryInterface
{
    public function getUserOrders(int $userId, int $perPage = 15): Paginator;

    public function find(int $id): ?Order;

    public function create(array $data): Order;

    public function update(Order $order, array $data): bool;
}
