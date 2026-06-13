<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BannerResource;
use App\Http\Responses\ApiResponse;
use App\Services\Settings\BannerService;
use Illuminate\Http\JsonResponse;

class BannerController extends Controller
{
    public function __construct(
        private readonly BannerService $bannerService,
    ) {}

    public function index(): JsonResponse
    {
        $banners = $this->bannerService->getActive();

        return ApiResponse::success(BannerResource::collection($banners));
    }
}
