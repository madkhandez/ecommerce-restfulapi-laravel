<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\CursorPaginator;

class EloquentProductRepository implements ProductRepositoryInterface
{
    public function searchAndFilter(array $filters, int $perPage = 15): CursorPaginator
    {
        $query = Product::query();

        if (isset($filters['search'])) {
            $search = $filters['search'];
            /** @phpstan-ignore-next-line */
            $query->whereRaw(['$text' => ['$search' => $search]]);
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', (int) $filters['category_id']);
        }

        if (! empty($filters['min_price'])) {
            $query->where('price', '>=', (float) $filters['min_price']);
        }

        if (! empty($filters['max_price'])) {
            $query->where('price', '<=', (float) $filters['max_price']);
        }

        if (! empty($filters['attributes']) && is_array($filters['attributes'])) {
            foreach ($filters['attributes'] as $key => $value) {
                $query->where('attributes.'.$key, $value);
            }
        }

        if (! empty($filters['badge'])) {
            if ($filters['badge'] === 'premium') {
                $query->where('price', '>', 500);
            } elseif ($filters['badge'] === 'low_stock') {
                $query->where('stock', '<', 10)->where('stock', '>', 0);
            } elseif ($filters['badge'] === 'new') {
                $query->where('created_at', '>', now()->subDays(30));
            }
        }

        $sortField = $filters['sort_by'] ?? 'created_at';
        $sortOrder = ($filters['sort_order'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        $query->orderBy($sortField, $sortOrder);

        // Phase 4 requires cursor-based pagination.
        // We will implement simple cursor pagination here.
        return $query->cursorPaginate($perPage);
    }

    public function find(string $id): ?Product
    {
        return Product::find($id);
    }

    public function create(array $data): Product
    {
        return Product::create($data);
    }

    public function update(Product $product, array $data): bool
    {
        return $product->update($data);
    }

    public function delete(Product $product): bool
    {
        return $product->delete();
    }
}
