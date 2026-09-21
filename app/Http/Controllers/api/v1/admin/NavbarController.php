<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Navbar\CreateNavbarRequest;
use App\Http\Requests\Navbar\DeleteNavbarRequest;
use App\Http\Requests\Navbar\ShowNavbarRequest;
use App\Http\Requests\Navbar\UpdateNavbarRequest;
use App\Services\NavbarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NavbarController extends Controller
{
    protected NavbarService $navbarService;

    public function __construct(NavbarService $navbarService)
    {
        $this->navbarService = $navbarService;
    }

    public function index(Request $request): JsonResponse
    {
        $navbars = $this->navbarService->readAll($request);
        return success("آیتم های منو به درستی نمایش داده شدند", $navbars);
    }

    public function show(ShowNavbarRequest $request): JsonResponse
    {
        $id = $request->input('id');
        $menuItems = $this->navbarService->show($id);
        return success("آیتم منو به درستی نمایش داده شد.", $menuItems);
    }

    public function store(CreateNavbarRequest $request): JsonResponse
    {
        $inputs = $request->only([
            'title',
            'slug',
            'href',
            'priority',
        ]);
        if ($request->input('parent_id'))
            $inputs['parent_id'] = $request->input('parent_id');
        if ($request->input('icon'))
            $inputs['icon'] = $request->input('icon');

        $menuItem = $this->navbarService->create($inputs);
        return success("آیتم منو با موفقیت ذخیره شد", $menuItem);

    }

    public function update(UpdateNavbarRequest $request): JsonResponse
    {
        $id = $request->input('id');
        $inputs = $request->only([
            'title',
            'slug',
            'href',
            'priority',
        ]);
        if ($request->input('parent_id'))
            $inputs['parent_id'] = $request->input('parent_id');
        if ($request->input('icon'))
            $inputs['icon'] = $request->input('icon');

        $menuItem = $this->navbarService->updateAndFetch($id, $inputs);
        return success("آیتم منو با موفقیت آپدیت شد", $menuItem);
    }

    public function destroy(DeleteNavbarRequest $request): JsonResponse
    {
        $id = $request->input('id');
        $menuItem = $this->navbarService->delete($id);
        return success("آیتم منو با موفقیت حذف شد", $menuItem);
    }

    /**
     * @return JsonResponse
     */
    public function roots(): JsonResponse
    {
        return success('روت ها با موفقیت نمایش داده شدند', $this->navbarService->getRootNavbars());
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function children(int $id): JsonResponse
    {
        return success("زیرشاخه های منو به درستی نمایش داده شدند", $this->navbarService->getNavbarChildren($id));
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function parent(int $id): JsonResponse
    {
        return success("پرنت آیتم مورد نظر نمایش داده شد", $this->navbarService->findNavbarParent($id));
    }
}
