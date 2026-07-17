<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_order()
    {
        $user = User::factory()->create();
        $product = Product::create([
            'name' => 'Test Product',
            'sku' => 'TEST-SKU-1',
            'category_id' => 1,
            'price' => 10.00,
            'stock' => 100
        ]);

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/orders', [
            'shipping_address' => [
                'street' => '123 Test St',
                'city' => 'Test City',
                'zip' => '12345',
                'country' => 'Test Country'
            ],
            'items' => [
                [
                    'product_id' => $product->_id,
                    'quantity' => 2
                ]
            ]
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'total_amount' => 20.00
        ]);
    }
}
