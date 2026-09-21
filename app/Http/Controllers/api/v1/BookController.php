<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Models\Episode;
use App\Models\Product;
use App\Services\BookService;
use App\Services\SoundService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{

    protected $bookService;

    /**
     * SearchController constructor.
     * @param BookService $bookService
     */
    public function __construct(BookService $bookService)
    {
        $this->bookService = $bookService;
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
        ini_set('memory_limit', '-1'); // unlimited memory limit
        ini_set('max_execution_time', 10000);
            $filePath = 'books/' . $episodeId . '/' . $file;
            $headers = array(
                'Cache-Control' => 'private',
                'Connection' => 'keep-alive',
                'Content-Disposition' => 'attachment; filename=' . $file . '',
                'Content-Length' => Storage::disk('remote-sftp')->size($filePath),
                'Content-Range' => 0,
                'Content-Type' => 'application/pdf'
            );
            return Storage::download($filePath,$file,$headers);
    }

    public function showSample(Request $request, $productId)
    {
        if ($request->filled('productId')) {
            $product = Product::findOrFail($request->input('productId'))->sampleProduct();
            abort_unless($product, 404);
            $episode = $product->courses->first()?->episodes->first();
        } else {
            $episode = Episode::find($productId);
        }
        $sample_file_name = $episode?->book?->sample_file_name;
        abort_unless($sample_file_name, 404);
        $filePath = 'books/' . $episode->id . '/' . $sample_file_name;
        $headers = array(
            'Cache-Control' => 'private',
            'Connection' => 'keep-alive',
            'Content-Disposition' => 'attachment; filename=' . $sample_file_name . '',
            'Content-Length' => Storage::disk('remote-sftp')->size($filePath),
            'Content-Range' => 0,
            'Content-Type' => 'application/pdf'
        );
        return Storage::disk('remote-sftp')->download($filePath, $sample_file_name, $headers);
    }
}
