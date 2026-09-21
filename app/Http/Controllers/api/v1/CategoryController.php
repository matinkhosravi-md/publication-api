<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\category\FieldCategoryRequest;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    /**
     * @var CategoryService
     */
    private $categoryService;

    /**
     * CategoryController constructor.
     *
     * @param CategoryService $categoryService
     */
    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    /**
     * Get all root categories
     *
     * @return JsonResponse
     */
    public function roots()
    {
        return success('Root categories list.', $this->categoryService->getRootCategories());
    }

    /**
     * Get direct children by category slug
     *
     * @param string $category
     *
     * @return JsonResponse
     */
    public function children(string $category)
    {
        return success('Category children.', $this->categoryService->getCategoryChildren($category));
    }

    /**
     * Get direct parent by category slug
     *
     * @param string $category
     *
     * @return JsonResponse
     */
    public function parent(string $category)
    {
        return success('Category parent.', $this->categoryService->findCategoryParent($category));
    }

    /**
     * Get descendants by category slug
     *
     * @param string $category
     *
     * @return JsonResponse
     */
    public function descendants(string $category)
    {
        return success('Category descendants.', $this->categoryService->getCategoryDescendants($category));
    }

    /**
     * Get ancestors by category slug
     *
     * @param string $category
     *
     * @return JsonResponse
     */
    public function ancestors(string $category)
    {
        return success('Category ancestors.', $this->categoryService->getCategoryAncestors($category));
    }

    /**
     * @param FieldCategoryRequest $request
     * @return CategoryService[]|\Illuminate\Database\Eloquent\Collection
     */
    public function showCategoryByField(FieldCategoryRequest $request)
    {
        return success('Category Show Successfully', $this->categoryService->filterByField($request->input('id')));
    }
}
