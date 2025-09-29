<?php

namespace App\Http\Controllers\Blog\Admin;

use App\Http\Requests\Blog\PostFormRequest;
use App\Pagination\PaginatorService;
use App\Repositories\Blog\Admin\Interfaces\PostRepositoryInterface;
use Exception;

class PostController extends BaseController
{
    /**
     * @var PostRepositoryInterface
     */
    private PostRepositoryInterface $postRepo;

    /**
     * PostController constructor.
     * @param PostRepositoryInterface $postRepo
     */
    public function __construct(PostRepositoryInterface $postRepo)
    {
        parent::__construct();

        $this->postRepo = $postRepo;
    }

    /**
     * Display a listing of the resource.
     */
    public function index($page = 1)
    {
        $paginator = PaginatorService::paginate(
            $this->postRepo->buildPaginatedQuery(),
            route('admin.blog.posts.paginated'),
            $page,
            20
        );

        return view('blog.admin.post.index', compact('paginator'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categoryList = $this->postRepo->getCategoryOptions();

        return view('blog.admin.post.create', compact('categoryList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostFormRequest $request)
    {
        try {
            $model = $this->postRepo->create($request->validated());
        } catch (Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create post. Please try again' . $e->getMessage());
        }

        return redirect()->route('admin.blog.posts.edit', $model->id)
            ->with('success', 'Post created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $model = $this->postRepo->findModel($id);
        if (!$model) {
            abort(404);
        }

        $categoryList = $this->postRepo->getCategoryOptions();

        return view('blog.admin.post.edit', compact('model', 'categoryList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostFormRequest $request, $id)
    {
        try {
            $result = $this->postRepo->update($id, $request->validated());

            if (!$result) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Post not found or update failed.');
            }

            return redirect()->back()
                ->with('success', 'Post updated successfully');
        } catch (Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update post. Please try again' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $model = $this->postRepo->findModel($id);
        if (!$model) {
            abort(404);
        }

        $model->delete();

        return redirect()->route('admin.blog.posts.index')->with('success', 'Post deleted successfully.');
    }
}
