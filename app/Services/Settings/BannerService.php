<?php

namespace App\Services\Settings;

use App\Contracts\Repositories\BannerRepositoryInterface;
use App\DTOs\CreateBannerDTO;
use App\DTOs\UpdateBannerDTO;
use App\Models\Banner;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class BannerService
{
    public function __construct(
        private readonly BannerRepositoryInterface $bannerRepository,
    ) {}

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->bannerRepository->paginate($filters, $perPage);
    }

    public function findById(int $id): ?Banner
    {
        return $this->bannerRepository->findById($id);
    }

    public function findActive(): Collection
    {
        return $this->bannerRepository->findActive();
    }

    public function getActive(): Collection
    {
        return $this->findActive();
    }

    public function create(CreateBannerDTO $dto): Banner
    {
        return $this->bannerRepository->create([
            'title' => $dto->title,
            'image' => $dto->image,
            'link' => $dto->link,
            'sort_order' => $dto->sortOrder,
            'status' => $dto->status,
        ]);
    }

    public function update(int $id, UpdateBannerDTO $dto): ?Banner
    {
        $data = array_filter([
            'title' => $dto->title,
            'image' => $dto->image,
            'link' => $dto->link,
            'sort_order' => $dto->sortOrder,
            'status' => $dto->status,
        ], fn ($value) => $value !== null);

        if ($data === []) {
            return $this->bannerRepository->findById($id);
        }

        return $this->bannerRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->bannerRepository->delete($id);
    }
}
