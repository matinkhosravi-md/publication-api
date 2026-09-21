<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\Scratch\DestroyScratchRequest;
use App\Http\Requests\admin\Scratch\ShowScratchRequest;
use App\Http\Requests\admin\Scratch\StoreScratchRequest;
use App\Http\Requests\admin\Scratch\UpdateScratchRequest;
use App\Services\ScratchService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


class ScratchController extends Controller
{
    /**
     * @var ScratchService
     */
    protected ScratchService $scratchService;

    public function __construct(ScratchService $scratchService)
    {
        $this->scratchService = $scratchService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        return success('Index Scratch Successfully', $this->scratchService->readAll($request));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreScratchRequest $request
     * @return JsonResponse
     */
    public function store(StoreScratchRequest $request): JsonResponse
    {
        $inputs = $request->except('quantity');
        $i = 1;
        $scratches = array();
        while ($i <= $request->input('quantity')) {
            $inputs["code"] = generate_otp(8);
            $inputs["image"] = generate_qrCode($inputs['code']);
            $scratch = $this->scratchService->create($inputs);
            $scratches[] = $scratch;
            ++$i;
        }
        return success('Store Successfully', $scratches);
    }

    /**
     * Display the specified resource.
     *
     * @param ShowScratchRequest $request
     * @return JsonResponse
     */
    public function show(ShowScratchRequest $request): JsonResponse
    {
        return success('show Scratch Successfully', $this->scratchService->show($request->input('scratch_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateScratchRequest $request
     * @return JsonResponse
     */
    public function update(UpdateScratchRequest $request): JsonResponse
    {
        $inputs = $request->except('scratch_id');
        if ($request->has('code'))
            $inputs["image"] = generate_qrCode($request->input('code'));
        $update = $this->scratchService->updateAndFetch($request->input('scratch_id'), $inputs);
        if ($update)
            return success('scratch successfully updated', $update);
        else
            return failed('An Unknown Error Is Happened');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyScratchRequest $request
     * @return JsonResponse
     */
    public function destroy(DestroyScratchRequest $request): JsonResponse
    {
        return success('Destroy Scratch Successfully', $this->scratchService->delete($request->input('scratch_id')));
    }
}
