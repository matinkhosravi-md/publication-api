<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\file\DeleteFileRequest;
use App\Http\Requests\admin\file\IndexFileRequest;
use App\Http\Requests\admin\file\StoreFileRequest;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexFileRequest $request
     * @return mixed
     */
    public function index(IndexFileRequest $request)
    {	
	//return dd(Storage::disk('remote-sftp')->allFiles('tmp/'));
        $files = new  Collection(
            Storage::disk('remote-sftp')->allFiles(
                'tmp/'
            )
        );
	
        $fileByType = $files->map(function ($item) use ($request) {
            if ($request->input('type') == 'video' && pathinfo($item, PATHINFO_EXTENSION) == 'mp4')
                return $item;
            if (in_array($request->input('type'), ['podcast', 'sound'], true) && pathinfo($item, PATHINFO_EXTENSION) == 'mp3')
                return $item;
            if (in_array($request->input('type'), ['book', 'article'], true) && pathinfo($item, PATHINFO_EXTENSION) == 'pdf')
                return $item;
        }
        )->reject(function ($name) {
            return $name == null;
        });
        return success('Index Files Successfully', compact('fileByType'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return mixed
     */
    public function store(Request $request)
    {
        $filePath = 'books/' . '5723'.'/'.'2021113005540161a5bc790a6a5.pdf';
       return Storage::disk('remote-sftp')->download($filePath);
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

    /**
     * Remove the specified resource from storage.
     *
     * @param DeleteFileRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(DeleteFileRequest $request)
    {
        $filepath = Storage::disk('products')->path('tmp' . '/' . $request->input('filename'));
        $delete = unlink($filepath);
        return success('Deleted File Successfully', $delete);
    }

    public function uploadTemp(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:pdf,mp4,mp3|max:204800']);
        $file = $request->file('file');
        $name = \Illuminate\Support\Str::uuid() . '.' . strtolower($file->getClientOriginalExtension());
        $path = $file->storeAs('tmp', $name, 'remote-sftp');
        abort_unless($path, 500, 'خطا در ذخیره فایل');
        return response()->json(['success' => true, 'data' => [
            'original_name' => $file->getClientOriginalName(), 'saved_name' => $name, 'path' => $path,
        ]]);
    }
}
