<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\stream\ShowFileRequest;
use App\Services\SoundService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class SoundController extends Controller
{
    protected $soundService;

    /**
     * SearchController constructor.
     * @param SoundService $soundService
     */
    public function __construct(SoundService $soundService)
    {
        $this->soundService = $soundService;
    }

    /**
     * Display the specified resource.
     *
     * @param Request $request
     * @param $episodeId
     * @param $file
     * @return mixed
     */
    public function show(Request $request, $episodeId, $file)
    {
        $filePath = 'sounds/' . $episodeId . '/' . $file;
        $headers = array(
            'Cache-Control' => 'private',
            'Connection' => 'keep-alive',
            'Content-Disposition' => 'attachment; filename=' . $file . '',
            'Content-Length' => Storage::disk('remote-sftp')->size($filePath),
            'Content-Range' => 0,
            'Content-Type' => 'audio/x-m4a'
        );
////        return Response::file(Storage::disk('remote-sftp')->get($filePath));
        return Storage::get($filePath);
    }
}
