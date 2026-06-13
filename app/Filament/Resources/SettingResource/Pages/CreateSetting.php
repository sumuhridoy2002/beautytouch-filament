<?php

namespace App\Filament\Resources\SettingResource\Pages;

use App\DTOs\UpsertSettingDTO;
use App\Filament\Resources\SettingResource;
use App\Services\Settings\SettingService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateSetting extends CreateRecord
{
    protected static string $resource = SettingResource::class;

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        return app(SettingService::class)->upsert(UpsertSettingDTO::fromArray($data));
    }
}
