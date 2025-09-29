<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use App\Pagination\CustomPaginator;

abstract class CoreRepository
{
    /**
     * @var Model
     */
    protected Model $model;

    /**
     * CoreRepository constructor.
     */
    public function __construct()
    {
        $this->model = app($this->getModelClass());
    }

    abstract protected function getModelClass(): string;

    /**
     * @return Model
     */
    public function startCondition(): Model
    {
        return app($this->getModelClass());
    }

}
