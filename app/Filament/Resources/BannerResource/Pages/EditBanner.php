<?php

namespace App\Filament\Resources\BannerResource\Pages;

use App\DTOs\UpdateBannerDTO;
use App\Filament\Concerns\ResolvesUploads;
use App\Filament\Resources\BannerResource;
use App\Services\Settings\BannerService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditBanner extends EditRecord
{
    use ResolvesUploads;

    protected static string $resource = BannerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->action(function (): void {
                    app(BannerService::class)->delete($this->getRecord()->id);

                    $this->redirect(BannerResource::getUrl('index'));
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
        return app(BannerService::class)->update($record->id, UpdateBannerDTO::fromArray($data))
            ?? $record;
    }
}
