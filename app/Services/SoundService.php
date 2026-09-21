<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 9/11/2021
 * Time: 3:18 PM
 */

namespace App\Services;


use App\Models\Sound;
use App\Repositories\Sound\SoundRepositoryInterface;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class SoundService extends BaseService
{
    /**
     * EpisodeService constructor.
     * @param SoundRepositoryInterface $repository
     */
    public function __construct(SoundRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function findEpisodeIdByFilename($filename)
    {
        return $this->repository->findEpisodeIdByFilename($filename);
    }

    /**
     * @param $episodeId
     * @param $filename
     * @return \Illuminate\Database\Eloquent\Model
     */
    public function showSampleFile($episodeId, $filename)
    {
        $filePath = 'sounds/' . $episodeId . '/' . $filename;
        return response()->file(Storage::disk('products')->path($filePath));
    }

    public function showMainFile($request, $episodeId,$filename)
    {
        if ($request->headers->has('Authorization')) {

            $filePath = 'sounds/' . $episodeId . '/' . $filename;

            return response()->file(Storage::disk('products')->path($filePath));
        } else {
            abort(403);
        }
    }


}
