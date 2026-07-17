<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use App\Traits\ApiResponses;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ApiResponses;

    public function __construct(
        protected ProductService $productService
    ) {}

    public function index(Request $request): JsonResponse
    {
        // For phase 4: Redis caching logic will be injected here or in service.
        $products = $this->productService->getProducts($request->all(), $request->input('per_page', 15));
        
        return $this->success(ProductResource::collection($products)->response()->getData(true), 'Products retrieved');
    }

    public function store(ProductRequest $request): JsonResponse
    {
        $product = $this->productService->createProduct($request->validated());
        return $this->success(new ProductResource($product), 'Product created', 201);
    }

    public function show(string $id): JsonResponse
    {
        $product = $this->productService->getProductById($id);
        
        if (!$product) {
            return $this->error('Product not found', 404);
        }

        return $this->success(new ProductResource($product), 'Product retrieved');
    }

    public function update(ProductRequest $request, string $id): JsonResponse
    {
        $product = $this->productService->getProductById($id);
        
        if (!$product) {
            return $this->error('Product not found', 404);
        }

        $this->productService->updateProduct($product, $request->validated());
        return $this->success(new ProductResource($product->fresh()), 'Product updated');
    }

    public function destroy(string $id): JsonResponse
    {
        $product = $this->productService->getProductById($id);
        
        if (!$product) {
            return $this->error('Product not found', 404);
        }

        $this->productService->deleteProduct($product);
        return $this->success(null, 'Product deleted');
    }
}
