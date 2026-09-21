<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\tax\CreateTaxRequest;
use App\Http\Requests\admin\tax\DestroyTaxRequest;
use App\Http\Requests\admin\tax\ShowTaxRequest;
use App\Http\Requests\admin\tax\UpdateTaxRequest;
use App\Models\Tax;
use App\Services\TaxService;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\Request;

class TaxController extends Controller
{
    protected $taxService;

    public function __construct(TaxService $taxService)
    {
        $this->taxService = $taxService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return success('Tax Index Successfully', $this->taxService->read($request));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param CreateTaxRequest $request
     * @param Filesystem $filesystem
     * @return \Illuminate\Http\Response
     */
    public function store(CreateTaxRequest $request, Filesystem $filesystem)
    {
        $inputs = $request->except('file');
        if ($request->hasFile('file')) {
            $inputs["icon"] = uploadFile($filesystem);
        }
        $create = $this->taxService->create($inputs);
        if ($create) {
            return success('Tax Store Successfully', $create);
        } else {
            return failed('Unknown Error For Store Tax', 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param ShowTaxRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowTaxRequest $request)
    {
        return success('Tax Showed Successfully', $this->taxService->show($request->input('tax_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateTaxRequest $request
     * @param Filesystem $filesystem
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateTaxRequest $request, Filesystem $filesystem)
    {
        $inputs = $request->except(['file','tax_id']);
        if ($request->hasFile('file')) {
            $inputs["icon"] = uploadFile($filesystem);
        }
        $update = $this->taxService->updateAndFetch($request->input('tax_id'), $inputs);
        if ($update) {
            return success('Tax Update Successfully', $update);
        } else {
            return failed('Unknown Error For Update Tax', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyTaxRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DestroyTaxRequest $request)
    {
        $delete = $this->taxService->delete($request->input('tax_id'));
        if ($delete) {
            return success('Tax Deleted Successfully', $delete);
        } else {
            return failed('Tax Deleted Unsuccessfully', 500);
        }
    }
}
