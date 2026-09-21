<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 9/11/2021
 * Time: 6:17 PM
 */

namespace App\Services;


use App\Repositories\Video\VideoRepositoryInterface;
use Illuminate\Support\Facades\Storage;

class VideoService extends BaseService
{
    /**
     * EpisodeService constructor.
     * @param VideoRepositoryInterface $repository
     */
    public function __construct(VideoRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }


    public function findEpisodeIdByFilename($episodeId)
    {
        return $this->repository->findEpisodeIdByFilename($episodeId);
    }



    /**
     * @param $filename
     * @param $episodeId
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function showSampleFile($episodeId,$filename)
    {
        $filePath = 'videos/' . $episodeId . '/hls/sample/' . $filename;
        return Storage::disk('products')->path($filePath);

    }

    /**
     * @param $request
     * @param $episodeId
     * @param $filename
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function showMainFile($request, $episodeId,$filename)
    {
//        if ($request->headers->has('Authorization')) {

            $filePath = 'videos/' . $episodeId . '/hls/main/' . $filename;

            return Storage::disk('products')->path($filePath);
//        } else {
//            abort(403);
//        }
    }
}
