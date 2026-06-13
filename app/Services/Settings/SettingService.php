<?php

namespace App\Services\Settings;

use App\Contracts\Repositories\SettingRepositoryInterface;
use App\DTOs\UpsertSettingDTO;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Collection;

class SettingService
{
    public function __construct(
        private readonly SettingRepositoryInterface $settingRepository,
    ) {}

    public function upsert(UpsertSettingDTO $dto): Setting
    {
        return $this->settingRepository->upsert($dto->key->value, $dto->value);
    }

    public function getPublicSettings(): Collection
    {
        return $this->settingRepository->getPublicSettings();
    }

    public function getAll(): Collection
    {
        return $this->settingRepository->getAll();
    }
}
