<?php

namespace App\DTOs;

use App\Enums\BannerStatus;

readonly class CreateBannerDTO
{
    public function __construct(
        public string $title,
        public string $image,
        public ?string $link = null,
        public int $sortOrder = 0,
        public BannerStatus $status = BannerStatus::Active,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'],
            image: $data['image'],
            link: $data['link'] ?? null,
            sortOrder: (int) ($data['sort_order'] ?? 0),
            status: isset($data['status'])
                ? ($data['status'] instanceof BannerStatus ? $data['status'] : BannerStatus::from($data['status']))
                : BannerStatus::Active,
        );
    }
}
