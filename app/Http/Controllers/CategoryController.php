<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Services\CategoryService;
use App\Traits\ApiResponses;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    use ApiResponses;

    public function __construct(
        protected CategoryService $categoryService
    ) {}

    public function index(): JsonResponse
    {
        $categories = $this->categoryService->getAllCategories();

        return $this->success(CategoryResource::collection($categories), 'Categories retrieved');
    }

    public function store(CategoryRequest $request): JsonResponse
    {
        $category = $this->categoryService->createCategory($request->validated());

        return $this->success(new CategoryResource($category), 'Category created', 201);
    }

    public function show(Category $category): JsonResponse
    {
        return $this->success(new CategoryResource($category), 'Category retrieved');
    }

    public function update(CategoryRequest $request, Category $category): JsonResponse
    {
        $this->categoryService->updateCategory($category, $request->validated());

        return $this->success(new CategoryResource($category->fresh()), 'Category updated');
    }

    public function destroy(Category $category): JsonResponse
    {
        $this->categoryService->deleteCategory($category);

        return $this->success(null, 'Category deleted');
    }
}
