<?php

namespace App\Repositories\Blog\Admin;

use App\Models\BlogPost;
use App\Models\User;
use App\Repositories\Blog\Admin\Interfaces\CategoryRepositoryInterface;
use App\Repositories\Blog\Admin\Interfaces\PostRepositoryInterface;
use App\Repositories\CoreRepository;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;

class PostRepository extends CoreRepository implements PostRepositoryInterface
{

    /**
     * @var CategoryRepositoryInterface
     */
    protected CategoryRepositoryInterface $categoryRepo;

    /**
     * PostRepository constructor.
     * @param CategoryRepositoryInterface $categoryRepo
     */
    public function __construct(CategoryRepositoryInterface $categoryRepo)
    {
        parent::__construct();
        $this->categoryRepo = $categoryRepo;
    }

    /**
     * @return string
     */
    protected function getModelClass(): string
    {
        return BlogPost::class;
    }

    /**
     * @param int $id
     * @return BlogPost|null
     */
    public function findModel(int $id): ?BlogPost
    {
        return $this->model->find($id);
    }

    /**
     * @param int|null $excludeId
     * @return Collection
     */
    public function getCategoryOptions(?int $excludeId = null): Collection
    {
        return $this->categoryRepo->getCategoryOptions($excludeId);
    }

    /**
     * @return Builder
     */
    public function buildPaginatedQuery(): Builder
    {
        $columns = ['id', 'user_id', 'title', 'category_id', 'is_published', 'created_at'];

        return $this->startCondition()
            ->select($columns)
            ->with([
                'category:id,title',
                'user:id,name'
            ])
            ->orderBy('created_at', 'DESC');
    }

    /**
     * @param array $data
     * @return BlogPost
     */
    public function create(array $data): BlogPost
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
