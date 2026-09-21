<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Enums\UserTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\admin\creator\DeleteCreatorRequest;
use App\Http\Requests\admin\creator\SaleReportRequest;
use App\Http\Requests\admin\creator\ShowCreatorRequest;
use App\Http\Requests\admin\creator\StoreCreatorRequest;
use App\Http\Requests\admin\creator\UpdateCreatorRequest;
use App\Services\CreatorService;
use App\Traits\SaleReport;
use Illuminate\Http\Request;

class CreatorController extends Controller
{
    use SaleReport;
    protected $creatorService;

    public function __construct(CreatorService $creatorService)
    {
        $this->creatorService = $creatorService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return success('Creators show successfully.',$this->creatorService->read($request));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreCreatorRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCreatorRequest $request)
    {
        $inputs = $this->profileInputs($request);
       $creators=$this->creatorService->create($inputs);
        if ($creators){
            return success('Creators Create successfully.',$creators);
        }else{
            return failed('An Unknown Error is Happened.');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param ShowCreatorRequest $request
     * @return CreatorService|\Illuminate\Database\Eloquent\Model|null|object
     */
    public function show(ShowCreatorRequest $request)
    {
        return success('Show Creator Successfully',$this->creatorService->show(request('id')));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param UpdateCreatorRequest $request
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCreatorRequest $request)
    {
        $input = $this->profileInputs($request);
       $update=$this->creatorService->updateAndFetch(request('creator_id'),$input);
        if ($update){
            return success('Update Creator Successfully',$update);
        }else{
            return failed('An Unknown Error is happened');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DeleteCreatorRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DeleteCreatorRequest $request)
    {
        $delete=$this->creatorService->delete(request('creator_id'));
        if ($delete){
            return success('Disable Creator Successfully',$delete);
        }else{
            return failed('This Creator Deleted Before');
        }
    }

    /**
     * @param SaleReportRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function saleReport(SaleReportRequest $request)
    {
        if (!$request->has('creator_id') && $request->user()->role == UserTypeEnum::CREATOR()->value)
            $creatorId = $this->getCreatorId($request->user()->id);
        else
            $creatorId = $request->input('creator_id');
        return success('Sale Report Is Ready',$this->saleReportCreator($creatorId));
    }

    private function profileInputs(Request $request): array
    {
        $inputs = $request->only(['name', 'meta_name', 'file', 'skill', 'priority',
            'academic_rank', 'field_of_study', 'teaching_university', 'extra_fields']);
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('creators', 'public');
            if (!$path) throw new \RuntimeException('Creator image could not be stored.');
            $inputs['image'] = $path;
        }
        return $inputs;
    }
}
