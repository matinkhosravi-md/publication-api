<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\course\DestroyCourseRequest;
use App\Http\Requests\admin\course\IndexCourseRequest;
use App\Http\Requests\admin\course\ShowCourseRequest;
use App\Http\Requests\admin\course\StoreCourseRequest;
use App\Http\Requests\admin\course\UpdateCourseRequest;
use App\Services\CourseService;
use Illuminate\Http\Request;

use App\Traits\AssignCourseToProduct;

class CourseController extends Controller
{
	use AssignCourseToProduct;
    protected $courseService;

    public function __construct(CourseService $courseService)
    {
        $this->courseService = $courseService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param IndexCourseRequest $request
     * @return \Illuminate\Http\Response
     */
    public function index(IndexCourseRequest $request)
    {
        return success('Show All Courses By Product Id Successfully', $this->courseService->readAll($request->input('product_id')));
    }

    public function indexCourseWithoutProductId(Request $request)
    {
        return success('', $this->courseService->indexCourseWithoutProductId($request));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreCourseRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreCourseRequest $request)
    {
        $inputs = $request->all();
$course=$this->courseService->create($inputs);

	$this->assignCourseToProduct($course->id,$course->product_id);
        return success('Store Course Successfully Done', );
    }

    /**
     * Display the specified resource.
     *
     * @param ShowCourseRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowCourseRequest $request)
    {
        return success('Course Show Successfully Done', $this->courseService->show($request->input('course_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateCourseRequest $request
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCourseRequest $request)
    {
        $inputs = $request->except('course_id');
        $update = $this->courseService->updateAndFetch($request->input('course_id'), $inputs);
        if ($update)
            return success('Course Update Successfully', $update);
        else
            return failed('An Unknown Error Happened', 500);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyCourseRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DestroyCourseRequest $request)
    {
        $delete = $this->courseService->delete($request->input('course_id'));
        if ($delete)
            return success('Delete Course Successfully', $delete);
        else
            return failed('An Unknown Error Is Happened');
    }
}
