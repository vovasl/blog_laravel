<?php

namespace App\Repositories\Blog\Admin;

use App\Models\BlogCategory;
use App\Repositories\Blog\Admin\Interfaces\CategoryRepositoryInterface;
use App\Repositories\CoreRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class CategoryRepository extends CoreRepository implements CategoryRepositoryInterface
{
    /**
     * @return string
     */
    protected function getModelClass(): string
    {
        return BlogCategory::class;
    }

    /**
     * @param int $id
     * @return BlogCategory|null
     */
    public function findModel(int $id): ?BlogCategory
    {
        return $this->model->find($id);
    }

    /**
     * @param int|null $excludeId
     * @return Collection
     */
    public function getCategoryOptions(?int $excludeId = null): Collection
    {
        $columns = ['id', 'title'];

        return $this->startCondition()
            ->select($columns)
            ->when($excludeId, function ($query, $excludeId) {
                return $query->where('id', '!=', $excludeId);
            })
            ->toBase()
            ->get();
    }

    /**
     * @return Builder
     */
    public function buildPaginatedQuery(): Builder
    {
        $columns = ['id', 'title', 'parent_id'];

        return $this->startCondition()
            ->select($columns)
            ->with('parent:id,title')
            ;
    }

    /**
     * @param array $data
     * @return BlogCategory
     */
    public function create(array $data): BlogCategory
    {
        return $this->model->create($data);
    }

    /**
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $model = $this->findModel($id);
        if (!$model) {
            return false;
        }

        return $model->update($data);
    }

}
