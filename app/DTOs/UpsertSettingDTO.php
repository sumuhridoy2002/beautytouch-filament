<?php

namespace App\DTOs;

use App\Enums\SettingKey;

readonly class UpsertSettingDTO
{
    public function __construct(
        public SettingKey $key,
        public ?string $value = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            key: $data['key'] instanceof SettingKey ? $data['key'] : SettingKey::from($data['key']),
            value: array_key_exists('value', $data) ? $data['value'] : null,
        );
    }
}
