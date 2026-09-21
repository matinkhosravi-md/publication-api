<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Services\CoworkerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CoworkerController extends Controller
{
    protected $coworkerService;

    /**
     * @param CoworkerService $coworkerService
     */
    public function __construct(CoworkerService $coworkerService)
    {
        $this->coworkerService = $coworkerService;
    }


    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        $coworkers = $this->coworkerService->readAll($request);
        return success("همه ی همکاران با موفقیت نمایش داده شدند", $coworkers);
    }
}
