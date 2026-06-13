<?php

namespace App\DTOs;

use App\Enums\CategoryStatus;

readonly class CreateCategoryDTO
{
    public function __construct(
        public string $name,
        public string $slug,
        public ?string $description = null,
        public ?string $image = null,
        public CategoryStatus $status = CategoryStatus::Active,
        public int $sortOrder = 0,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            slug: $data['slug'],
            description: $data['description'] ?? null,
            image: $data['image'] ?? null,
            status: isset($data['status'])
                ? ($data['status'] instanceof CategoryStatus ? $data['status'] : CategoryStatus::from($data['status']))
                : CategoryStatus::Active,
            sortOrder: (int) ($data['sort_order'] ?? 0),
        );
    }
}
