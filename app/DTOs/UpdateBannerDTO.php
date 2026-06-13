<?php

namespace App\DTOs;

use App\Enums\BannerStatus;

readonly class UpdateBannerDTO
{
    public function __construct(
        public ?string $title = null,
        public ?string $image = null,
        public ?string $link = null,
        public ?int $sortOrder = null,
        public ?BannerStatus $status = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'] ?? null,
            image: array_key_exists('image', $data) ? $data['image'] : null,
            link: array_key_exists('link', $data) ? $data['link'] : null,
            sortOrder: isset($data['sort_order']) ? (int) $data['sort_order'] : null,
            status: isset($data['status'])
                ? ($data['status'] instanceof BannerStatus ? $data['status'] : BannerStatus::from($data['status']))
                : null,
        );
    }
}
