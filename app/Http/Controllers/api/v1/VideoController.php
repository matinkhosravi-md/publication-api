<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\stream\ShowFileRequest;
use App\Models\Video;
use App\Services\VideoService;
use http\Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    protected $videoService;

    /**
     * SearchController constructor.
     * @param VideoService $videoService
     */
    public function __construct(VideoService $videoService)
    {
        $this->videoService = $videoService;
    }

    /**
     * Display the specified resource.
     *
     * @param Request $request
     * @param $episodeId
     * @param $type
     * @param $file
     * @return mixed
     */
    public function show(Request $request, $episodeId, $type, $file)
    {
        $filePath = "/videos/{$episodeId}/hls/{$type}/{$file}";
        $headers = array(
//            'Cache-Control' => 'private',
//            'Connection' => 'keep-alive',
//            'Content-Disposition' => 'filename=' . $file . '',
//            'Content-Length' => Storage::disk('remote-sftp')->size($filePath.$file),
//            'Content-Range' => 0,
            'Content-Type' => 'application/x-mpegURL',
            'isHls' => true

        );

//        return Storage::disk('remote-sftp')->response(
//            $filePath,
//            $file,
//           $headers
//        );
        return Storage::get($filePath);

    }
}
