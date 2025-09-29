<?php

namespace App\Observers;

use App\Models\BlogPost;
use Illuminate\Support\Str;
use App\Jobs\LogBlogPostCreated;

class BlogPostObserver
{
    /**
     * @param BlogPost $blogPost
     */
    public function creating(BlogPost $blogPost)
    {
        $blogPost->user_id = auth()->id() ?? 1;
    }
    /**
     * Handle the BlogPost "created" event.
     */
    public function created(BlogPost $blogPost): void
    {
        LogBlogPostCreated::dispatch($blogPost);
    }

    /**
     * Handle the BlogPost "updated" event.
     */
    public function updated(BlogPost $blogPost): void
    {

    }

    /**
     * @param BlogPost $blogPost
     */
    public function saving(BlogPost $blogPost)
    {
        if (trim((string)$blogPost->slug) === '') {
            $blogPost->slug = Str::slug($blogPost->title);
        }

        if ($blogPost->isDirty('is_published')) {
            $blogPost->published_at = $blogPost->is_published ? now() : null;
        }

        $this->setHtml($blogPost);
    }

    /**
     * Handle the BlogPost "deleted" event.
     */
    public function deleted(BlogPost $blogPost): void
    {
        //
    }

    /**
     * Handle the BlogPost "restored" event.
     */
    public function restored(BlogPost $blogPost): void
    {
        //
    }

    /**
     * Handle the BlogPost "force deleted" event.
     */
    public function forceDeleted(BlogPost $blogPost): void
    {
        //
    }

    /**
     * @param BlogPost $blogPost
     */
    protected function setHtml(BlogPost $blogPost)
    {
        if ($blogPost->isDirty('content_row')) {
            $blogPost->content_html = $blogPost->content_row;
        }
    }
}
