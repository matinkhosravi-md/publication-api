<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\scratch\checkAndActiveProduct;
use App\Services\ScratchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
     * Store a newly created resource in storage.
     *
     * @param checkAndActiveProduct $request
     * @return JsonResponse
     */
    public function checkScratchAndActiveProduct(checkAndActiveProduct $request): JsonResponse
    {
        if ($this->checkScratch($request->input('code'))) {
            return success('محصول مورد نظر با موفقیت اضافه شد.', $this->activeProduct($request->input('code'), $request->user()->id));
        }
        return failed('این کد قبلا استفاده شده است.');
    }

    /**
     * @param string $code
     * @return bool
     */
    protected function checkScratch(string $code): bool
    {
        return $this->scratchService->checkScratch($code);
    }

    /**
     * @param string $code
     * @param int $userId
     * @return mixed
     */
    protected function activeProduct(string $code, int $userId): mixed
    {
        return $this->scratchService->activeProduct($code, $userId);
    }

}
