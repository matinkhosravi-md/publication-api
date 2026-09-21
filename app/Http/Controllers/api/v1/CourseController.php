<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\course\IndexCourseRequest;
use App\Http\Requests\course\ShowCourseRequest;
use App\Http\Requests\episode\IndexEpisodeRequest;
use App\Services\CourseService;

class CourseController extends Controller
{
    protected $courseService;
    public function __construct(CourseService $courseService)
    {
        $this->courseService=$courseService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param IndexCourseRequest $request
     * @return \Illuminate\Http\Response
     */
    public function index(IndexCourseRequest $request)
    {
        return success('Course Show Successfully',$this->courseService->readAll($request->input('id')));
    }

    /**
     * Display the specified resource.
     *
     * @param ShowCourseRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(ShowCourseRequest $request)
    {
        return success('Course Show Successfully',$this->courseService->show($request->input('id')));
    }
}
