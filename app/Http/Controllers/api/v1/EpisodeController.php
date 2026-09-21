<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\episode\IndexEpisodeRequest;
use App\Http\Requests\episode\ShowEpisodeRequest;
use App\Jobs\ConvertBook;
use App\Jobs\ConvertSound;
use App\Jobs\ConvertVideo;
use App\Services\EpisodeService;
use Carbon\Carbon;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Morilog\Jalali\Jalalian;

class EpisodeController extends Controller
{
    protected $episodeService;

    public function __construct(EpisodeService $episodeService)
    {
        $this->episodeService = $episodeService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param IndexEpisodeRequest $request
     * @return \Illuminate\Http\Response
     */
    public function index(IndexEpisodeRequest $request)
    {
        return success('Episode Show Successfully', $this->episodeService->readAll($request->input('id')));
    }

    /**
     * Display the specified resource.
     *
     * @param ShowEpisodeRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(ShowEpisodeRequest $request)
    {
        return success('Episode Show Successfully', $this->episodeService->show($request->input('episode_id')));
    }

    public function showFilenameByEpisodeId(ShowEpisodeRequest $request)
    {
        $episodeId=$request->input('episode_id');
        $password='';
        $relation = $this->episodeService->showFilenameByEpisodeId($episodeId);
        $filename = '';
        if ($request->input('is_buying') == 0) {
            $filename = $relation->sample_file_name;
            $type='sample';
        } elseif ($request->input('is_buying') == 1) {
            $filename = $relation->file_name;
            $type='main';
            if (isset($relation->password))
                $password=$relation->password;
        }


        return success('filename Show Successfully', compact('filename','type','episodeId','password'));
    }


}
