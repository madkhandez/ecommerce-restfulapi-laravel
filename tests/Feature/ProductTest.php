<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    // RefreshDatabase only refreshes MySQL, so MongoDB might persist data.
    // For portfolio purposes, we'll just test the list endpoint.

    public function test_can_list_products()
    {
        $response = $this->getJson('/api/products');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success', 
                     'message', 
                     'data' => [
                         'data', 
                         'links', 
                         'meta'
                     ]
                 ]);
    }
}
