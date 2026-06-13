<?php

namespace App\Services\Catalog;

use App\Contracts\Repositories\CategoryRepositoryInterface;
use App\DTOs\CreateCategoryDTO;
use App\DTOs\UpdateCategoryDTO;
use App\Enums\CategoryStatus;
use App\Models\Category;
use App\Support\SlugGenerator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CategoryService
{
    public function __construct(
        private readonly CategoryRepositoryInterface $categoryRepository,
        private readonly SlugGenerator $slugGenerator,
    ) {}

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->categoryRepository->paginate($filters, $perPage);
    }

    public function findById(int $id): ?Category
    {
        return $this->categoryRepository->findById($id);
    }

    public function findBySlug(string $slug): ?Category
    {
        return $this->categoryRepository->findBySlug($slug);
    }

    public function findActiveBySlug(string $slug): ?Category
    {
        $category = $this->categoryRepository->findBySlug($slug);

        if ($category === null || $category->status !== CategoryStatus::Active) {
            return null;
        }

        return $category;
    }

    public function paginateActive(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $filters['status'] = CategoryStatus::Active;

        return $this->paginate($filters, $perPage);
    }

    public function create(CreateCategoryDTO $dto): Category
    {
        $slug = $this->generateUniqueSlug($dto->name);

        return $this->categoryRepository->create([
            'name' => $dto->name,
            'slug' => $slug,
            'description' => $dto->description,
            'image' => $dto->image,
            'status' => $dto->status,
            'sort_order' => $dto->sortOrder,
        ]);
    }

    public function update(int $id, UpdateCategoryDTO $dto): ?Category
    {
        $category = $this->categoryRepository->findById($id);

        if ($category === null) {
            return null;
        }

        $data = array_filter([
            'name' => $dto->name,
            'description' => $dto->description,
            'image' => $dto->image,
            'status' => $dto->status,
            'sort_order' => $dto->sortOrder,
        ], fn ($value) => $value !== null);

        if ($dto->slug !== null) {
            $data['slug'] = $this->generateUniqueSlug($dto->slug, $id);
        } elseif ($dto->name !== null) {
            $data['slug'] = $this->generateUniqueSlug($dto->name, $id);
        }

        if ($data === []) {
            return $category;
        }

        return $this->categoryRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->categoryRepository->delete($id);
    }

    private function generateUniqueSlug(string $value, ?int $excludeId = null): string
    {
        return $this->slugGenerator->generate(
            $value,
            fn (string $slug): bool => ($existing = $this->categoryRepository->findBySlug($slug)) !== null
                && $existing->id !== $excludeId,
        );
    }
}
