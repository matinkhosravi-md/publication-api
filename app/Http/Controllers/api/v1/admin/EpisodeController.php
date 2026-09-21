<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\episode\DestroyEpisodeRequest;
use App\Http\Requests\admin\episode\IndexEpisodeRequest;
use App\Http\Requests\admin\episode\ShowEpisodeRequest;
use App\Http\Requests\admin\episode\StoreEpisodeRequest;
use App\Http\Requests\admin\episode\UpdateEpisodeRequest;
use App\Http\Requests\admin\episode\UploadFileForEpisodeRequest;
use App\Jobs\ConvertBook;
use App\Jobs\ConvertSound;
use App\Jobs\ConvertVideo;
use App\Services\EpisodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\FFmpeg\FFmpeg;


use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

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
        return success('Episodes Successfully Indexed', $this->episodeService->readAll($request->input('course_id')));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreEpisodeRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreEpisodeRequest $request)
    {
        $inputs = $request->only([
            'type',
            'episode_number',
            'course_id',
            'title',
            'description'
        ]);
        $inputJob = $request->only([
            'type',
            'filename',
            'course_id'
        ]);

//return dd(filesDirectory() . $inputJob["type"] . 's/' . "fuckingtest");
        $store = $this->episodeService->create($inputs);
        $inputJob["episode_id"] = $store->id;
        if ($request->input('type') == 'sound') {
            $convertSound = ConvertSound::dispatch($inputJob);
        } else if ($request->input('type') == 'video') {
            $convertVideo = ConvertVideo::dispatch($inputJob);
        } else if ($request->input('type') == 'book' || $request->input('type') == 'article') {
            $inputJob["password"] = Str::random(20);
            $convertBook = ConvertBook::dispatch($inputJob);
        }
        if ($store)
            return success('Episode Store Successfully', $store);
        else
            return failed('An Unknown Error Is Happened', 500);
    }

    /**
     * Display the specified resource.
     *
     * @param ShowEpisodeRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowEpisodeRequest $request)
    {
        return success('Show Episode Successfully', $this->episodeService->show($request->input('episode_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateEpisodeRequest $request
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateEpisodeRequest $request)
    {
        $inputs = $request->except('episode_id');
        $update = $this->episodeService->updateAndFetch($request->input('episode_id'), $inputs);
        if ($request->has('filename')) {
            $this->episodeService->deleteRelationOfEpisode($request->input('episode_id'),$request->input('type'));
            $inputJob = $request->only([
                'type',
                'filename',
                'course_id',
                'episode_id',
            ]);
            if ($request->input('type') == 'sound') {
                $convertSound = ConvertSound::dispatch($inputJob);
            } else if ($request->input('type') == 'video') {
                $convertVideo = ConvertVideo::dispatch($inputJob);
            } else if ($request->input('type') == 'book' || $request->input('type') == 'article') {
                $inputJob["password"] = Str::random(20);
                $convertBook = ConvertBook::dispatch($inputJob);
            }
        }
        if ($update)
            return success('Episode Successfully Updated', $update);
        else
            return failed('An Unknown Error Is Happened');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyEpisodeRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DestroyEpisodeRequest $request)
    {
        $delete = $this->episodeService->delete($request->input('episode_id'));
        if ($delete)
            return success('Episode Successfully Done', $delete);
        else
            return failed('An Unknown Error Is Happened');
    }

    /**
     * @param UploadFileForEpisodeRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createEpisode(UploadFileForEpisodeRequest $request)
    {
        $input = $request->only([
            'episode_id',
            'type',
            'filename',
            'product_id'
        ]);
	return($request->all());
        if ($request->input('type') == 'sound') {
            ConvertSound::dispatch($input);
        } else if ($request->input('type') == 'video') {
            ConvertVideo::dispatch($input);
        } else if ($request->input('type') == 'book' || $request->input('type') == 'article') {
            $input["password"] = Str::random(20);
            ConvertBook::dispatch($input);
        }
        return success('Episode File Is Going To Queue Successfully', $input);
    }

}
