<?php

namespace App\Filament\Resources\CategoryResource\Pages;

use App\DTOs\UpdateCategoryDTO;
use App\Filament\Concerns\ResolvesUploads;
use App\Filament\Resources\CategoryResource;
use App\Services\Catalog\CategoryService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditCategory extends EditRecord
{
    use ResolvesUploads;

    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->action(function (): void {
                    app(CategoryService::class)->delete($this->getRecord()->id);

                    $this->redirect(CategoryResource::getUrl('index'));
                }),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $this->normalizeUploads($data, ['image']);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return app(CategoryService::class)->update($record->id, UpdateCategoryDTO::fromArray($data))
            ?? $record;
    }
}
