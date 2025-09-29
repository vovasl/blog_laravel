<?php

namespace App\Http\Controllers\Blog\Admin;

use App\Http\Requests\Blog\CategoryFormRequest;
use App\Pagination\PaginatorService;
use App\Repositories\Blog\Admin\Interfaces\CategoryRepositoryInterface;
use Exception;

class CategoryController extends BaseController
{
    /**
     * @var CategoryRepositoryInterface
     */
    private CategoryRepositoryInterface $categoryRepo;

    /**
     * CategoryController constructor.
     * @param CategoryRepositoryInterface $categoryRepo
     */
    public function __construct(CategoryRepositoryInterface $categoryRepo)
    {
        parent::__construct();

        $this->categoryRepo = $categoryRepo;
    }

    /**
     * Display a listing of the resource.
     */
    public function index($page = 1)
    {
        $paginator = PaginatorService::paginate(
            $this->categoryRepo->buildPaginatedQuery(),
            route('admin.blog.categories.paginated'),
            $page
        );

        return view('blog.admin.category.index', compact('paginator'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categoryList = $this->categoryRepo->getCategoryOptions();

        return view('blog.admin.category.create', compact('categoryList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryFormRequest $request)
    {
        try {
            $model = $this->categoryRepo->create($request->validated());
        } catch (Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create category. Please try again');
        }

        return redirect()->route('admin.blog.categories.edit', $model->id)
            ->with('success', 'Category created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $model = $this->categoryRepo->findModel($id);
        if (!$model) {
            abort(404);
        }

        $categoryList = $this->categoryRepo->getCategoryOptions($id);

        return view('blog.admin.category.edit', compact('model', 'categoryList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryFormRequest $request, $id)
    {
        try {
            $result = $this->categoryRepo->update($id, $request->validated());

            if (!$result) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Category not found or update failed.');
            }

            return redirect()->back()
                ->with('success', 'Category updated successfully');
        } catch (Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update category. Please try again');
        }
    }
}
