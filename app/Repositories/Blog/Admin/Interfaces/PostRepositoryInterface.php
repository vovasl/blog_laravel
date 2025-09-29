<?php

namespace App\Repositories\Blog\Admin\Interfaces;

use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

interface PostRepositoryInterface
{
    public function findModel(int $id): ?BlogPost;

    public function getCategoryOptions(?int $excludeId = null): Collection;

    public function buildPaginatedQuery(): Builder;

    public function create(array $data): BlogPost;

    public function update(int $id, array $data): bool;
}
