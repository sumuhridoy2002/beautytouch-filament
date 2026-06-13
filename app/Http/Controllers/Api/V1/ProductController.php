<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Catalog\IndexProductRequest;
use App\Http\Requests\Api\V1\Catalog\SearchProductRequest;
use App\Http\Resources\ProductResource;
use App\Http\Responses\ApiResponse;
use App\Services\Catalog\ProductSearchService;
use App\Services\Catalog\ProductService;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
        private readonly ProductSearchService $productSearchService,
    ) {}

    public function index(IndexProductRequest $request): JsonResponse
    {
        $paginator = $this->productService->paginateActive(
            $request->filters(),
            $request->perPage(),
        );

        return ApiResponse::paginated(
            $paginator,
            ProductResource::collection($paginator),
        );
    }

    public function search(SearchProductRequest $request): JsonResponse
    {
        $paginator = $this->productSearchService->search(
            $request->queryString(),
            $request->filters(),
        );

        return ApiResponse::paginated(
            $paginator,
            ProductResource::collection($paginator),
        );
    }

    public function show(string $slug): JsonResponse
    {
        $product = $this->productService->findActiveBySlug($slug);

        if ($product === null) {
            return ApiResponse::error('Product not found.', 404);
        }

        return ApiResponse::success(new ProductResource($product));
    }
}
