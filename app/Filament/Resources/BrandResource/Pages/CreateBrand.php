<?php

namespace App\Filament\Resources\BrandResource\Pages;

use App\DTOs\CreateBrandDTO;
use App\Filament\Concerns\ResolvesUploads;
use App\Filament\Resources\BrandResource;
use App\Services\Catalog\BrandService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateBrand extends CreateRecord
{
    use ResolvesUploads;

    protected static string $resource = BrandResource::class;

    /**
     * @param  array<string, mixed>  $data
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data = $this->normalizeUploads($data, ['logo']);

        if (blank($data['slug'] ?? null)) {
            $data['slug'] = $data['name'];
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        return app(BrandService::class)->create(CreateBrandDTO::fromArray($data));
    }
}
