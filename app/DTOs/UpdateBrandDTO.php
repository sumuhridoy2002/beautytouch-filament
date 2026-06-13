<?php

namespace App\DTOs;

use App\Enums\BrandStatus;

readonly class UpdateBrandDTO
{
    public function __construct(
        public ?string $name = null,
        public ?string $slug = null,
        public ?string $logo = null,
        public ?string $description = null,
        public ?BrandStatus $status = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            slug: $data['slug'] ?? null,
            logo: array_key_exists('logo', $data) ? $data['logo'] : null,
            description: array_key_exists('description', $data) ? $data['description'] : null,
            status: isset($data['status'])
                ? ($data['status'] instanceof BrandStatus ? $data['status'] : BrandStatus::from($data['status']))
                : null,
        );
    }
}
