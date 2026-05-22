<?php

declare(strict_types=1);

namespace App\Services\Ecommerce;

use App\Repositories\Interfaces\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

final class CategoryService
{
    public function __construct(private readonly CategoryRepositoryInterface $repository) {}

    public function getAllCategories(): Collection
    {
        return $this->repository->all();
    }

    public function getParentCategories(): Collection
    {
        return $this->repository->getParentCategories();
    }

    public function createCategory(array $data): \App\Models\Category
    {
        $data['slug'] = Str::slug($data['name']);
        return $this->repository->create($data);
    }

    public function updateCategory(int $id, array $data): \App\Models\Category
    {
        $data['slug'] = Str::slug($data['name']);
        return $this->repository->update($id, $data);
    }

    public function deleteCategory(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getCategoryById(int $id): \App\Models\Category
    {
        return $this->repository->findById($id);
    }
}
