<?php

namespace App\Pagination;

use Illuminate\Pagination\LengthAwarePaginator;

class CustomPaginator extends LengthAwarePaginator
{
    /**
     * @param int $page
     * @return string
     */
    public function url($page): string
    {
        $page = max(1, (int) $page);

        $base = rtrim($this->path, '/');

        $url = $page > 1 ? $base . '/' . $page : preg_replace('#/page$#', '', $base);

        if (count($this->query) > 0) {
            $url .= '?' . http_build_query($this->query);
        }

        return $url . $this->buildFragment();
    }
}
