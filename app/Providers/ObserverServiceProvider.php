<?php

namespace App\Providers;

use App\Models\BlogCategory;
use App\Observers\BlogCategoryObserver;
use Illuminate\Support\ServiceProvider;
use App\Models\BlogPost;
use App\Observers\BlogPostObserver;

class ObserverServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        BlogPost::observe(BlogPostObserver::class);
        BlogCategory::observe(BlogCategoryObserver::class);
    }
}
