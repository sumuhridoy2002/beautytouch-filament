<?php

namespace App\Filament\Resources\CategoryResource\Pages;

use App\DTOs\CreateCategoryDTO;
use App\Filament\Concerns\ResolvesUploads;
use App\Filament\Resources\CategoryResource;
use App\Services\Catalog\CategoryService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateCategory extends CreateRecord
{
    use ResolvesUploads;

    protected static string $resource = CategoryResource::class;

    /**
     * @param  array<string, mixed>  $data
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data = $this->normalizeUploads($data, ['image']);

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
        return app(CategoryService::class)->create(CreateCategoryDTO::fromArray($data));
    }
}
