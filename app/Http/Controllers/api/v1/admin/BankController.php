<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Bank\DestroyBankRequest;
use App\Http\Requests\Bank\ShowBankRequest;
use App\Http\Requests\Bank\StoreBankRequest;
use App\Http\Requests\Bank\UpdateBankRequest;
use App\Services\BankService;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\Request;

class BankController extends Controller
{
    protected $bankService;

    public function __construct(BankService $bankService)
    {
        $this->bankService = $bankService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return success('Bank Successfully index',$this->bankService->readAll());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreBankRequest $request
     * @param Filesystem $filesystem
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBankRequest $request, Filesystem $filesystem)
    {
        $inputs = $request->only(['name']);
        if ($request->has('file'))
            $inputs["logo"] = uploadFile($filesystem);
        return success('Bank Created Successfully', $this->bankService->create($inputs));
    }

    /**
     * Display the specified resource.
     *
     * @param ShowBankRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowBankRequest $request)
    {
        return success('Bank Showed By Id',$this->bankService->show($request->input('bank_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateBankRequest $request
     * @param Filesystem $filesystem
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBankRequest $request, Filesystem $filesystem)
    {
        $inputs = $request->only(['name']);
        if ($request->has('file'))
            $inputs["logo"] = uploadFile($filesystem);
        return success('Bank Updated Successfully', $this->bankService->updateAndFetch($request->input('bank_id'), $inputs));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyBankRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DestroyBankRequest $request)
    {
        return success('Bank Deleted Successfully', $this->bankService->delete($request->input('bank_id')));
    }
}
