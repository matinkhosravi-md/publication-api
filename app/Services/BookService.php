<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 9/11/2021
 * Time: 6:17 PM
 */

namespace App\Services;


use App\Repositories\Book\BookRepositoryInterface;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class BookService extends BaseService
{
    const SAMPLE_FILE_PERCENTAGE = 15;
    const SAMPLE_FILE_MIN_PAGE = 10;
    const SAMPLE_FILE_MAX_PAGE = 30;

    /**
     * EpisodeService constructor.
     * @param BookRepositoryInterface $repository
     */
    public function __construct(BookRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param $book
     * @param $episodeId
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function showSampleFile($book, $episodeId)
    {
        $filePath = 'books/' . $episodeId . '/' . $book->sample_file_name;

        $headers = array(
            'Cache-Control' => 'private',
            'Connection' => 'keep-alive',
            'Content-Disposition' => 'attachment; filename=' . $book->sample_file_name . '',
            'Content-Length' => filesize(Storage::disk('products')->path($filePath)),
            'Content-Range' => 0,
            'Content-Type' => 'application/pdf'
        );
        return Response::download(Storage::disk('products')->path($filePath), $book->sample_file_name, $headers);
    }

    public function showMainFile($request, $book)
    {
        if ($request->headers->has('Authorization')) {

            $filePath = 'books/' . $request->episode_id . '/' . $book->file_name;

            $headers = array(
                'Cache-Control' => 'private',
                'Connection' => 'keep-alive',
                'Content-Disposition' => 'attachment; filename=' . $book->file_name . '',
                'Content-Length' => filesize(Storage::disk('products')->path($filePath)),
                'Content-Range' => 0,
                'Content-Type' => 'application/pdf'
            );
            return Response::download(Storage::disk('products')->path($filePath), $book->file_name, $headers);
        }
            abort(403);
    }

}
