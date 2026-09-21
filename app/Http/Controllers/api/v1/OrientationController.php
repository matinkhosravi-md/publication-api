<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Models\Orientation;
use App\Services\OrientationService;
use Illuminate\Http\Request;

class OrientationController extends Controller
{
    private $orientationService;

    public function __construct(OrientationService $orientationService)
    {
        $this->orientationService = $orientationService;
    }

    public function index(Request $request)
    {
        return success('Orientation list.', $this->orientationService->readAll());
    }

}
