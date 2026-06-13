<?php

namespace App\DTOs;

use App\Enums\CategoryStatus;

readonly class UpdateCategoryDTO
{
    public function __construct(
        public ?string $name = null,
        public ?string $slug = null,
        public ?string $description = null,
        public ?string $image = null,
        public ?CategoryStatus $status = null,
        public ?int $sortOrder = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            slug: $data['slug'] ?? null,
            description: array_key_exists('description', $data) ? $data['description'] : null,
            image: array_key_exists('image', $data) ? $data['image'] : null,
            status: isset($data['status'])
                ? ($data['status'] instanceof CategoryStatus ? $data['status'] : CategoryStatus::from($data['status']))
                : null,
            sortOrder: isset($data['sort_order']) ? (int) $data['sort_order'] : null,
        );
    }
}
