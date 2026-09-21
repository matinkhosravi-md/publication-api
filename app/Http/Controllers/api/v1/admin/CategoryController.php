<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\category\DeleteCategoryRequest;
use App\Http\Requests\admin\category\StoreCategoryRequest;
use App\Http\Requests\admin\category\UpdateCategoryRequest;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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

    public function index()
    {
        return success('Show All Categories In Tree',$this->categoryService->readAll());
    }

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
     * Store a newly created resource in storage.
     *
     * @param StoreCategoryRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCategoryRequest $request)
    {
        $inputs = $request->only([
            'name',
            'slug',
        ]);
        if ($request->has('parent_id')){
            $inputs['parent_id'] = $request->input('parent_id');
            $inputs["order"]=2;
        }else{
            $inputs['order']=1;
        }
        $create = $this->categoryService->create($inputs);
        if ($create) {
            return success('Category Store Successfully',$create);
        }
        return failed('An Unknown Error Is Happened');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateCategoryRequest $request
     * @return JsonResponse
     */
    public function update(UpdateCategoryRequest $request)
    {
        $inputs = $request->only([
            'name',
            'slug',
            'parent_id'
        ]);
        $update = $this->categoryService->updateAndFetch($request->input('category_id'), $inputs);
        if ($update) {
            return success('Update Category is Successfully Done', $update);
        }
        return failed('An Unknown Error Is Happened');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DeleteCategoryRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DeleteCategoryRequest $request)
    {
        $delete = $this->categoryService->delete($request->input('category_id'));
        if ($delete) {
            return success('Delete Category is Successfully Done', $delete);
        }
        return failed('An Unknown Error Is Happened');
    }
}
