<?php

namespace App\Filament\Resources\BrandResource\Pages;

use App\DTOs\UpdateBrandDTO;
use App\Filament\Concerns\ResolvesUploads;
use App\Filament\Resources\BrandResource;
use App\Services\Catalog\BrandService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditBrand extends EditRecord
{
    use ResolvesUploads;

    protected static string $resource = BrandResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->action(function (): void {
                    app(BrandService::class)->delete($this->getRecord()->id);

                    $this->redirect(BrandResource::getUrl('index'));
                }),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $this->normalizeUploads($data, ['logo']);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return app(BrandService::class)->update($record->id, UpdateBrandDTO::fromArray($data))
            ?? $record;
    }
}
