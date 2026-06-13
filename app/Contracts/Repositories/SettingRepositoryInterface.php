<?php

namespace App\Contracts\Repositories;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Collection;

interface SettingRepositoryInterface
{
    public function getByKey(string $key): ?Setting;

    public function upsert(string $key, ?string $value): Setting;

    public function getAll(): Collection;

    public function getPublicSettings(): Collection;
}
