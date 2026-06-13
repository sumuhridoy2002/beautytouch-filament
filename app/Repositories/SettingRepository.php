<?php

namespace App\Repositories;

use App\Contracts\Repositories\SettingRepositoryInterface;
use App\Enums\SettingKey;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Collection;

class SettingRepository implements SettingRepositoryInterface
{
    public function getByKey(string $key): ?Setting
    {
        return Setting::query()->where('key', $key)->first();
    }

    public function upsert(string $key, ?string $value): Setting
    {
        return Setting::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    public function getAll(): Collection
    {
        return Setting::query()->orderBy('key')->get();
    }

    public function getPublicSettings(): Collection
    {
        $publicKeys = collect(SettingKey::cases())
            ->filter(fn (SettingKey $key): bool => $key->isPublic())
            ->map(fn (SettingKey $key): string => $key->value)
            ->all();

        return Setting::query()
            ->whereIn('key', $publicKeys)
            ->orderBy('key')
            ->get();
    }
}
