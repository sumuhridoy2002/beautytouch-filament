<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\DTOs\UpdateProductDTO;
use App\Filament\Concerns\ResolvesUploads;
use App\Filament\Resources\ProductResource;
use App\Services\Catalog\ProductService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditProduct extends EditRecord
{
    use ResolvesUploads;

    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->action(function (): void {
                    app(ProductService::class)->delete($this->getRecord()->id);

                    $this->redirect(ProductResource::getUrl('index'));
                }),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $this->normalizeUploads($data, ['thumbnail']);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return app(ProductService::class)->update($record->id, UpdateProductDTO::fromArray($data))
            ?? $record;
    }
}
