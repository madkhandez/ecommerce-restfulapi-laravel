<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use App\Traits\ApiResponses;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    use ApiResponses;

    public function __construct(
        protected OrderService $orderService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $orders = $this->orderService->getUserOrders($request->user()->id, $request->input('per_page', 15));
        return $this->success(OrderResource::collection($orders)->response()->getData(true), 'Orders retrieved');
    }

    public function store(OrderRequest $request): JsonResponse
    {
        $order = $this->orderService->createOrder(
            $request->user()->id,
            $request->validated('items'),
            $request->validated('shipping_address')
        );
        return $this->success(new OrderResource($order), 'Order created', 201);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $isAdmin = $user->role === 'admin';
        
        $order = $this->orderService->getOrderById($id, $user->id, $isAdmin);
        
        if (!$order) {
            return $this->error('Order not found', 404);
        }

        return $this->success(new OrderResource($order), 'Order retrieved');
    }

    public function cancel(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $isAdmin = $user->role === 'admin';
        
        $order = $this->orderService->getOrderById($id, $user->id, $isAdmin);
        
        if (!$order) {
            return $this->error('Order not found', 404);
        }

        $this->orderService->cancelOrder($order);
        
        return $this->success(new OrderResource($order->fresh()), 'Order cancelled');
    }
}
