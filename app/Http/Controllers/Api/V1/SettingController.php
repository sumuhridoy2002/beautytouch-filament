<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\SettingResource;
use App\Http\Responses\ApiResponse;
use App\Services\Settings\SettingService;
use Illuminate\Http\JsonResponse;

class SettingController extends Controller
{
    public function __construct(
        private readonly SettingService $settingService,
    ) {}

    public function public(): JsonResponse
    {
        $settings = $this->settingService->getPublicSettings();

        return ApiResponse::success(SettingResource::collection($settings));
    }
}
