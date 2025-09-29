<?php

namespace App\Repositories\Blog\Admin\Interfaces;

use App\Models\BlogCategory;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;

interface CategoryRepositoryInterface
{
    public function findModel(int $id): ?BlogCategory;

    public function getCategoryOptions(?int $excludeId = null): Collection;

    public function buildPaginatedQuery(): Builder;

    public function create(array $data): BlogCategory;

    public function update(int $id, array $data): bool;
}
