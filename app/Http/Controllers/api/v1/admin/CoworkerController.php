<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\Coworker\CreateCoworkerRequest;
use App\Http\Requests\admin\Coworker\DeleteCoworkerRequest;
use App\Http\Requests\admin\Coworker\ShowCoworkerRequest;
use App\Http\Requests\admin\Coworker\UpdateCoworkerRequest;
use App\Services\CoworkerService;
use App\Services\CreatorService;
use Illuminate\Http\Request;

class CoworkerController extends Controller
{
    protected $coworkerService;

    /**
     * @param CoworkerService $coworkerService
     */
    public function __construct(CoworkerService $coworkerService)
    {
        $this->coworkerService = $coworkerService;
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function index(Request $request)
    {
        $coworkers = $this->coworkerService->readAll($request);
        return success("همه ی همکاران با موفقیت نمایش داده شدند", $coworkers);
    }

    /**
     * @param ShowCoworkerRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(ShowCoworkerRequest $request)
    {
        $id = $request->input('id');
        $coworker = $this->coworkerService->show((int)$id);
        return success("همکار مورد نظر با موفقیت نمایش داده شد.", $coworker);
    }

    /**
     * @param CreateCoworkerRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(CreateCoworkerRequest $request)
    {
        $inputs = $request->only(["name"]);
        $inputs['file'] = uploadFileBase64();
        if ($request->has('slug'))
            $inputs['slug'] = $request->input('slug');
        else
            $inputs['slug'] = "#_" . $request->input('name');
        $coworker = $this->coworkerService->create($inputs);
        return success("همکار مورد نظر با موفقیت ساخته شد", $coworker);
    }


    /**
     * @param UpdateCoworkerRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateCoworkerRequest $request)
    {
        $id = $request->input('id');

        $inputs = $request->only(['name','slug']);
        $inputs['file'] = uploadFileBase64();

        $coworker = $this->coworkerService->updateAndFetch($id, $inputs);

        return success("همکار مورد نظر با موفقیت اپدیت شد", $coworker);
    }

    public function destroy(DeleteCoworkerRequest $request)
    {
        $id = $request->input('id');
        $response = $this->coworkerService->delete($id);
        return success("همکار مد نظر با موفقیت حذف شد", $response);
    }
}
