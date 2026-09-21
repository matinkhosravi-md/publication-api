<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\creditCode\ShowCreditCodeRequest;
use App\Http\Requests\admin\creditCode\StoreCreditCodeRequest;
use App\Http\Requests\admin\creditCode\UpdateCreditCodeRequest;
use App\Services\CreditCodeService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CreditController extends Controller
{
    protected $creditCodeService;

    public function __construct(CreditCodeService $creditCodeService)
    {
        $this->creditCodeService = $creditCodeService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        return success('Credit Code Index Successfully', $this->creditCodeService->readAll($request));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  StoreCreditCodeRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreCreditCodeRequest $request)
    {
        $inputs = $request->only([
            'code',
            'discount_percent',
            'discount_amount',
            'discount_type'
        ]);
         $relations = $request->only([
            'product_id',
            'user_id'
        ]);
        $inputs['expire_at'] = Carbon::now()->addDays($request->input('expire_at'));
        $creditCode = $this->creditCodeService->createWithRelation($inputs, $relations);
        if ($creditCode) {
            return success('Credit Code added successfully', $creditCode);
        } else {
            return failed('An Unknown Error is Happened.');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  ShowCreditCodeRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(ShowCreditCodeRequest $request)
    {
        return success('CreditCode Showed Successfully', $this->creditCodeService->readSingle($request->input('credit_code_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  UpdateCreditCodeRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateCreditCodeRequest $request)
    {
        $input = $request->except(['credit_code_id', 'expire_at']);
        $input['expire_at'] = Carbon::now()->addDays($request->input('expire_at'));
        $update = $this->creditCodeService->updateAndFetch($request->input('credit_code_id'), $input);
        if ($update) {
            return success('Update Credit Code successfully', $update);
        } else {
            return failed('An Unknown Error is happened');
        }
    }

}
