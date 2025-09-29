<?php

namespace App\Pagination;

use Illuminate\Database\Eloquent\Builder;

class PaginatorService
{
    /**
     * @param Builder $query
     * @param string $path
     * @param int $page
     * @param int $perPage
     * @return CustomPaginator
     */
    public static function paginate(Builder $query, string $path, int $page, int $perPage = 10): CustomPaginator
    {
        $total = (clone $query)->count();

        $items = $query->forPage($page, $perPage)->get();

        return new CustomPaginator(
            $items,
            $total,
            $perPage,
            $page,
            [
                'path' => rtrim($path, '/'),
                'query' => request()->query(),
            ]
        );
    }
}
