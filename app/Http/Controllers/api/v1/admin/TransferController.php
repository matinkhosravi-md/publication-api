<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\transfer\DeleteTransferRequest;
use App\Http\Requests\admin\transfer\ShowTransferRequest;
use App\Http\Requests\admin\transfer\StoreTransferRequest;
use App\Http\Requests\admin\transfer\UpdateTransferRequest;
use App\Services\TransferService;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\Request;

class TransferController extends Controller
{
    protected $transferService;

    public function __construct(TransferService $transferService)
    {
        $this->transferService = $transferService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return success('Transfer Index Successfully', $this->transferService->read($request));
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param StoreTransferRequest $request
     * @param Filesystem $filesystem
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTransferRequest $request, Filesystem $filesystem)
    {
        $inputs = $request->except('file');
        if ($request->hasFile('file')) {
            $inputs["icon"] = uploadFile($filesystem);
        }
        $create = $this->transferService->create($inputs);
        if ($create) {
            return success('Transfer Store Successfully', $create);
        } else {
            return failed('Unknown Error For Store Transfer', 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param ShowTransferRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(ShowTransferRequest $request)
    {
        return success('Transfer Showed Successfully', $this->transferService->show($request->input('transfer_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateTransferRequest $request
     * @param Filesystem $filesystem
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateTransferRequest $request, Filesystem $filesystem)
    {
        $inputs = $request->except(['file','transfer_id']);
        if ($request->hasFile('file')) {
            $inputs["icon"] = uploadFile($filesystem);
        }
        $update = $this->transferService->updateAndFetch($request->input('transfer_id'), $inputs);
        if ($update) {
            return success('Transfer Update Successfully', $update);
        } else {
            return failed('Unknown Error For Update Transfer', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DeleteTransferRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DeleteTransferRequest $request)
    {
        $delete = $this->transferService->delete($request->input('transfer_id'));
        if ($delete) {
            return success('Transfer Deleted Successfully', $delete);
        } else {
            return failed('Transfer Deleted Unsuccessfully', 500);
        }
    }
}
