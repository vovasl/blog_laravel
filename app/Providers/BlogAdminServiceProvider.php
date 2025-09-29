<?php

namespace App\Providers;

use App\Repositories\Blog\Admin\CategoryRepository;
use App\Repositories\Blog\Admin\Interfaces\CategoryRepositoryInterface;
use App\Repositories\Blog\Admin\Interfaces\PostRepositoryInterface;
use App\Repositories\Blog\Admin\PostRepository;
use Illuminate\Support\ServiceProvider;

class BlogAdminServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(CategoryRepositoryInterface::class,CategoryRepository::class);
        $this->app->bind(PostRepositoryInterface::class,PostRepository::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
