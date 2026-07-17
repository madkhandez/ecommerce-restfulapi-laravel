<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Support\Facades\Cache;

class ProductService
{
    public function __construct(
        protected ProductRepositoryInterface $productRepository
    ) {}

    public function getProducts(array $filters, int $perPage = 15): CursorPaginator
    {
        // Removed Cache::remember here because caching CursorPaginator objects 
        // with MongoDB models can sometimes result in __PHP_Incomplete_Class upon deserialization.
        return $this->productRepository->searchAndFilter($filters, $perPage);
    }

    public function getProductById(string $id): ?Product
    {
        return $this->productRepository->find($id);
    }

    public function createProduct(array $data): Product
    {
        Cache::tags(['products'])->flush();

        return $this->productRepository->create($data);
    }

    public function updateProduct(Product $product, array $data): bool
    {
        Cache::tags(['products'])->flush();

        return $this->productRepository->update($product, $data);
    }

    public function deleteProduct(Product $product): bool
    {
        Cache::tags(['products'])->flush();

        return $this->productRepository->delete($product);
    }
}
