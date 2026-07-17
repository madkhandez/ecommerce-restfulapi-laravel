<?php

namespace Tests\Unit;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderService;
use App\Repositories\Eloquent\EloquentOrderRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class OrderServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_order_insufficient_stock()
    {
        $user = User::factory()->create();
        $product = Product::create([
            'name' => 'Low Stock Product',
            'sku' => 'LOW-STOCK',
            'category_id' => 1,
            'price' => 50,
            'stock' => 1
        ]);

        $orderService = new OrderService(new EloquentOrderRepository());

        $this->expectException(HttpException::class);
        $this->expectExceptionMessage('Insufficient stock for product: Low Stock Product');

        $orderService->createOrder($user->id, [
            ['product_id' => $product->_id, 'quantity' => 2]
        ], ['street' => '123 Test St']);
    }
}
