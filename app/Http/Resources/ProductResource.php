<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Product
 */
class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->resource->_id,
            'name' => $this->resource->name,
            'sku' => $this->resource->sku,
            'category_id' => $this->resource->category_id,
            'price' => $this->resource->price,
            'stock' => $this->resource->stock,
            'attributes' => $this->resource->attributes ?? [],
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
        ];
    }
}
