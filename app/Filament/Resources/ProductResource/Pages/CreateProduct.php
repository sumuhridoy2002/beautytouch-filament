<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\DTOs\CreateProductDTO;
use App\Filament\Concerns\ResolvesUploads;
use App\Filament\Resources\ProductResource;
use App\Services\Catalog\ProductService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateProduct extends CreateRecord
{
    use ResolvesUploads;

    protected static string $resource = ProductResource::class;

    /**
     * @param  array<string, mixed>  $data
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data = $this->normalizeUploads($data, ['thumbnail']);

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
        return app(ProductService::class)->create(CreateProductDTO::fromArray($data));
    }
}
