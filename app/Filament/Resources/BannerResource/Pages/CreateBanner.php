<?php

namespace App\Filament\Resources\BannerResource\Pages;

use App\DTOs\CreateBannerDTO;
use App\Filament\Concerns\ResolvesUploads;
use App\Filament\Resources\BannerResource;
use App\Services\Settings\BannerService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateBanner extends CreateRecord
{
    use ResolvesUploads;

    protected static string $resource = BannerResource::class;

    /**
     * @param  array<string, mixed>  $data
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->normalizeUploads($data, ['image']);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        return app(BannerService::class)->create(CreateBannerDTO::fromArray($data));
    }
}
