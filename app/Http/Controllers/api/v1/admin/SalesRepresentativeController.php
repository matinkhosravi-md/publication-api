<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\SalesRepresentative\CreateSalesRepresentativeRequest;
use App\Http\Requests\admin\SalesRepresentative\DeleteSalesRepresentativeRequest;
use App\Http\Requests\admin\SalesRepresentative\ShowSalesRepresentativeRequest;
use App\Http\Requests\admin\SalesRepresentative\UpdateSalesRepresentativeRequest;
use App\Services\SalesRepresentativeService;
use Illuminate\Http\Request;

class SalesRepresentativeController extends Controller
{
    protected $SalesRepresentativeService;

    /**
     * @param SalesRepresentativeService $SalesRepresentativeService
     */
    public function __construct(SalesRepresentativeService $SalesRepresentativeService)
    {
        $this->SalesRepresentativeService = $SalesRepresentativeService;
    }

    public function index(Request $request)
    {
        $salesRepresentatives = $this->SalesRepresentativeService->readAll($request);
        return success("نمایندگان فروش با موفقیت نمایش داده شدند", $salesRepresentatives);
    }

    public function show(ShowSalesRepresentativeRequest $request)
    {
        $id = $request->input('id');
        $salesRepresentative = $this->SalesRepresentativeService->show($id);
        return success("نماینده فروش با موفقیت نمایش داده شد", $salesRepresentative);
    }

    public function store(CreateSalesRepresentativeRequest $request)
    {
        $inputs = $request->only(['name', 'phone', 'slug', 'state', 'city', 'address']);
        if ($request->has('file'))

            $inputs['file'] = uploadFileBase64();

        $salesRepresentative = $this->SalesRepresentativeService->create($inputs);
        return success("نماینده فروش با موفقیت ذخیره شد", $salesRepresentative);
    }

    public function update(UpdateSalesRepresentativeRequest $request)
    {
        $id = $request->input('id');
        $inputs = $request->only(['name', 'phone', 'slug', 'state', 'city', 'address']);
        if ($request->has('file'))
            $inputs['file'] = uploadFileBase64();

        $salesRepresentative = $this->SalesRepresentativeService->updateAndFetch($id, $inputs);
        return success("نماینده مورد نظر با موفقیت آپدیت شد", $salesRepresentative);
    }

    public function destroy(DeleteSalesRepresentativeRequest $request)
    {
        $id = $request->input('id');
        $salesRepresentative = $this->SalesRepresentativeService->delete($id);
        return success("نماینده فروش با موفقیت حذف شد", $salesRepresentative);
    }
}
