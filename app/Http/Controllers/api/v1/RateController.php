<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\rate\ShowRateRequest;
use App\Http\Requests\rate\StoreRateRequest;
use App\Http\Requests\rate\UpdateRateRequest;
use App\Services\RateService;
use App\Traits\GetProductIds;
use Illuminate\Http\Request;

class RateController extends Controller
{
    use GetProductIds;

    protected $rateService;

    public function __construct(RateService $rateService)
    {
        $this->rateService = $rateService;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreRateRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRateRequest $request)
    {
        $inputs = $request->only([
            'product_id',
            'rate'
        ]);

        $inputs["user_id"] = $request->user()->id;
        $create = $this->rateService->createOrUpdate($inputs);
        if ($create) {
            return success('Rate Store Successfully', $create);
        }
        return failed('An Unknown Error Is Happened');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateRateRequest $request
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRateRequest $request)
    {
        $inputs = $request->only([
            'rate'
        ]);
        $inputs["user_id"] = $request->user()->id;
        $update = $this->rateService->updateAndFetch($request->input('id'), $inputs);
        if ($update) {
            return success('Rate Update Successfully', $update);
        }
        return failed('An Unknown Error Is Happened');
    }


    /**
     * @param ShowRateRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(ShowRateRequest $request)
    {
        if ($request->has('package_id'))
            $productId = $this->getProductIdForRateFromPackageId($request->input('package_id'));
        else
            $productId=$request->input('product_id');
        $rate = $this->rateService->show($productId, $request->user()->id);
        $userRate = $rate;
        $ratePercente = $this->rateService->getAverageOfRateRange($productId);
        return success('Show Rate OF User Successfully', compact('userRate', 'ratePercente'));
    }
}
