<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\field\ChooseFieldRequest;
use App\Http\Requests\field\FieldOrientationRequest;
use App\Services\FieldService;
use Illuminate\Http\Request;

class FieldController extends Controller
{
    private $fieldService;

    public function __construct(FieldService $fieldService)
    {
        $this->fieldService = $fieldService;
    }

    public function index(Request $request)
    {
        return success('Field list.', $this->fieldService->read($request));
    }

    public function show(Request $request)
    {
        return success('Field list.', $this->fieldService->readSingle($request->input('id')));
    }


}
