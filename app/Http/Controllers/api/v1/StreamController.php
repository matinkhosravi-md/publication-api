<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\stream\ShowFileRequest;
use App\Services\BookService;
use App\Services\EpisodeService;
use App\Services\SoundService;
use App\Services\VideoService;
use Illuminate\Http\Request;

class StreamController extends Controller
{
    protected $episodeService;
    protected $soundService;
    protected $videoService;
    protected $bookService;

    public function __construct(EpisodeService $episodeService, VideoService $videoService, BookService $bookService, SoundService $soundService)
    {
        $this->episodeService = $episodeService;
        $this->soundService = $soundService;
        $this->videoService = $videoService;
        $this->bookService = $bookService;
    }

    public function showSampleFile(ShowFileRequest $request)
    {
        $episode = $this->episodeService->stream($request->input('episode_id'));
        switch ($request->input('type')) {
            case 'sound';
                return $this->soundService->showSampleFile($request->input('filename'));
                break;
            case 'video';
                return $this->videoService->showSampleFile($episode);
                break;
            case 'e-book';
                return $this->bookService->showSampleFile($episode);
                break;
        }
    }
}
