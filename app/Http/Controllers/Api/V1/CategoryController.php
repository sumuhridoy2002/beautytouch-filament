<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Catalog\IndexCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Responses\ApiResponse;
use App\Services\Catalog\CategoryService;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryService $categoryService,
    ) {}

    public function index(IndexCategoryRequest $request): JsonResponse
    {
        $paginator = $this->categoryService->paginateActive(
            $request->filters(),
            $request->perPage(),
        );

        return ApiResponse::paginated(
            $paginator,
            CategoryResource::collection($paginator),
        );
    }

    public function show(string $slug): JsonResponse
    {
        $category = $this->categoryService->findActiveBySlug($slug);

        if ($category === null) {
            return ApiResponse::error('Category not found.', 404);
        }

        return ApiResponse::success(new CategoryResource($category));
    }
}
