<?php

namespace App\DTOs;

use App\Enums\BrandStatus;

readonly class CreateBrandDTO
{
    public function __construct(
        public string $name,
        public string $slug,
        public ?string $logo = null,
        public ?string $description = null,
        public BrandStatus $status = BrandStatus::Active,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            slug: $data['slug'],
            logo: $data['logo'] ?? null,
            description: $data['description'] ?? null,
            status: isset($data['status'])
                ? ($data['status'] instanceof BrandStatus ? $data['status'] : BrandStatus::from($data['status']))
                : BrandStatus::Active,
        );
    }
}
