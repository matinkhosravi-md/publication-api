<?php

namespace App\Http\Controllers\api\v1\publisher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Account\DestroyAccountRequest;
use App\Http\Requests\Account\ShowAccountRequest;
use App\Http\Requests\Account\StoreAccountRequest;
use App\Http\Requests\Account\UpdateAccountRequest;
use App\Services\AccountService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AccountController extends Controller
{
    protected AccountService $accountService;

    public function __construct(AccountService $accountService)
    {
        $this->accountService = $accountService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        return success('Account Index Successfully Done', $this->accountService->read($request));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreAccountRequest $request
     * @return JsonResponse
     */
    public function store(StoreAccountRequest $request): JsonResponse
    {
        $inputs = $request->all();
        $inputs["user_id"] = $request->user()->id;
        return success('Account Show By Id', $this->accountService->create($inputs));
    }

    /**
     * Display the specified resource.
     *
     * @param ShowAccountRequest $request
     * @return JsonResponse
     */
    public function show(ShowAccountRequest $request): JsonResponse
    {
        return success('Account Show By Id', $this->accountService->show($request->input('account_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateAccountRequest $request
     * @return JsonResponse
     */
    public function update(UpdateAccountRequest $request): JsonResponse
    {
        $inputs = $request->except('account_id');
        return success('Account Updated Successfully', $this->accountService->updateAndFetch($request->input('account_id'), $inputs));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyAccountRequest $request
     * @return JsonResponse
     */
    public function destroy(DestroyAccountRequest $request): JsonResponse
    {
        return success('Account SuccessFully Deleted', $this->accountService->delete($request->input('account_id')));
    }

    public function activeAccount(Request $request): JsonResponse
    {
        return success('Active Account Successfully Showed', $this->accountService->active($request->user()->id));
    }
}
