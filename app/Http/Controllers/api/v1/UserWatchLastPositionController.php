<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserWatchLastPosition\ShowUWLPRequest;
use App\Http\Requests\UserWatchLastPosition\StoreUWLPRequest;
use App\Services\UserWatchLastPositionService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Morilog\Jalali\Jalalian;

class UserWatchLastPositionController extends Controller
{
    protected $userWatchLastPositionService;

    public function __construct(UserWatchLastPositionService $userWatchLastPositionService)
    {
        $this->userWatchLastPositionService = $userWatchLastPositionService;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreUWLPRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreUWLPRequest $request)
    {
        $inputs = $request->all();
        $inputs['user_id'] = $request->user()->id;
        $thereIsEpisodeWithThisUserId = $this->userWatchLastPositionService->thereIsEpisodeWithThisUserId($inputs);
        if ($thereIsEpisodeWithThisUserId != null) {
            $createOrUpdate = $this->userWatchLastPositionService->updateAndFetch($thereIsEpisodeWithThisUserId->id, $inputs);
        } else {
            $createOrUpdate = $this->userWatchLastPositionService->create($inputs);
        }
        return success('Create Or Update UWLP Successfully', $createOrUpdate);
    }

    /**
     * Display the specified resource.
     *
     * @param ShowUWLPRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowUWLPRequest $request)
    {
        $data=$this->userWatchLastPositionService->show($request->input('episode_id'),$request->user()->id);
        if (!is_null($data))
            return success('Show Positions Successfully', $data);
        else{
            $response=[
                "id" => 0,
                "user_id"=>$request->user()->id,
                "episode_id"=>$request->input('episode_id'),
                "last_position" => 0,
                "created_at"=>Jalalian::now()->toString(),
            ];
            return success('Show Positions Successfully', $response);
        }


    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }
}
