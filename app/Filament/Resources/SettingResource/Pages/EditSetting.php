<?php

namespace App\Filament\Resources\SettingResource\Pages;

use App\DTOs\UpsertSettingDTO;
use App\Filament\Resources\SettingResource;
use App\Services\Settings\SettingService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditSetting extends EditRecord
{
    protected static string $resource = SettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->action(function (): void {
                    $this->getRecord()->delete();

                    $this->redirect(SettingResource::getUrl('index'));
                }),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return app(SettingService::class)->upsert(UpsertSettingDTO::fromArray($data));
    }
}
