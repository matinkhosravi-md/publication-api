<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\Department\DeleteDepartmentRequest;
use App\Http\Requests\admin\Department\ShowDepartmentRequest;
use App\Http\Requests\admin\Department\StoreDepartmentRequest;
use App\Http\Requests\admin\Department\UpdateDepartmentRequest;
use App\Models\Department;
use App\Services\DepartmentService;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    protected $departmentService;

    public function __construct(DepartmentService $departmentService)
    {
        $this->departmentService = $departmentService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return success('Department Index Successfully Done', $this->departmentService->readAll());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreDepartmentRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDepartmentRequest $request)
    {
        $inputs = $request->all();
        return success('Department Successfully Create', $this->departmentService->create($inputs));
    }

    /**
     * Display the specified resource.
     *
     * @param ShowDepartmentRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowDepartmentRequest $request)
    {
        return success('Show Department Successfully Done', $this->departmentService->show($request->input('department_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateDepartmentRequest $request
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDepartmentRequest $request)
    {
        $inputs = $request->except('department_id');
        $update = $this->departmentService->updateAndFetch($request->input('department_id'), $inputs);
        if ($update)
            return success('Update Department Successfully Done', $update);
        else
            return failed('Update Error Happened');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DeleteDepartmentRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DeleteDepartmentRequest $request)
    {
        return success('Destroy Department Successfully Done', $this->departmentService->delete($request->input('department_id')));
    }
}
