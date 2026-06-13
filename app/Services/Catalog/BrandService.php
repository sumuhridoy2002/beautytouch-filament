<?php

namespace App\Services\Catalog;

use App\Contracts\Repositories\BrandRepositoryInterface;
use App\DTOs\CreateBrandDTO;
use App\DTOs\UpdateBrandDTO;
use App\Enums\BrandStatus;
use App\Models\Brand;
use App\Support\SlugGenerator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class BrandService
{
    public function __construct(
        private readonly BrandRepositoryInterface $brandRepository,
        private readonly SlugGenerator $slugGenerator,
    ) {}

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->brandRepository->paginate($filters, $perPage);
    }

    public function findById(int $id): ?Brand
    {
        return $this->brandRepository->findById($id);
    }

    public function findBySlug(string $slug): ?Brand
    {
        return $this->brandRepository->findBySlug($slug);
    }

    public function findActiveBySlug(string $slug): ?Brand
    {
        $brand = $this->brandRepository->findBySlug($slug);

        if ($brand === null || $brand->status !== BrandStatus::Active) {
            return null;
        }

        return $brand;
    }

    public function paginateActive(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $filters['status'] = BrandStatus::Active;

        return $this->paginate($filters, $perPage);
    }

    public function create(CreateBrandDTO $dto): Brand
    {
        $slug = $this->generateUniqueSlug($dto->name);

        return $this->brandRepository->create([
            'name' => $dto->name,
            'slug' => $slug,
            'logo' => $dto->logo,
            'description' => $dto->description,
            'status' => $dto->status,
        ]);
    }

    public function update(int $id, UpdateBrandDTO $dto): ?Brand
    {
        $brand = $this->brandRepository->findById($id);

        if ($brand === null) {
            return null;
        }

        $data = array_filter([
            'name' => $dto->name,
            'logo' => $dto->logo,
            'description' => $dto->description,
            'status' => $dto->status,
        ], fn ($value) => $value !== null);

        if ($dto->slug !== null) {
            $data['slug'] = $this->generateUniqueSlug($dto->slug, $id);
        } elseif ($dto->name !== null) {
            $data['slug'] = $this->generateUniqueSlug($dto->name, $id);
        }

        if ($data === []) {
            return $brand;
        }

        return $this->brandRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->brandRepository->delete($id);
    }

    private function generateUniqueSlug(string $value, ?int $excludeId = null): string
    {
        return $this->slugGenerator->generate(
            $value,
            fn (string $slug): bool => ($existing = $this->brandRepository->findBySlug($slug)) !== null
                && $existing->id !== $excludeId,
        );
    }
}
