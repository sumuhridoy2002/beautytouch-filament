<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Catalog\IndexBrandRequest;
use App\Http\Resources\BrandResource;
use App\Http\Responses\ApiResponse;
use App\Services\Catalog\BrandService;
use Illuminate\Http\JsonResponse;

class BrandController extends Controller
{
    public function __construct(
        private readonly BrandService $brandService,
    ) {}

    public function index(IndexBrandRequest $request): JsonResponse
    {
        $paginator = $this->brandService->paginateActive(
            $request->filters(),
            $request->perPage(),
        );

        return ApiResponse::paginated(
            $paginator,
            BrandResource::collection($paginator),
        );
    }

    public function show(string $slug): JsonResponse
    {
        $brand = $this->brandService->findActiveBySlug($slug);

        if ($brand === null) {
            return ApiResponse::error('Brand not found.', 404);
        }

        return ApiResponse::success(new BrandResource($brand));
    }
}
