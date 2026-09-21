<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\bookmark\DestroyBookmarkRequest;
use App\Http\Requests\bookmark\ShowBookmarkRequest;
use App\Http\Requests\bookmark\StoreBookmarkRequest;
use App\Http\Requests\bookmark\UpdateBookmarkRequest;
use App\Services\BookmarkService;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    protected $bookmarkService;

    public function __construct(BookmarkService $bookmarkService)
    {
        $this->bookmarkService = $bookmarkService;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreBookmarkRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBookmarkRequest $request)
    {
        $inputs = $request->all();
        $inputs["user_id"] = $request->user()->id;
        if ($this->bookmarkService->thereIsBookmarkForThisUserAndProductBefore($inputs) == 0) {
            $create = $this->bookmarkService->create($inputs);
            if ($create) {
                return success('بوکمارک با موفقیت اضافه شد.', $create);
            } else {
                return failed('خطایی رخ داده است.');
            }
        } else {
            return failed('کاربر قبلا این محصول را بوکمارک کرده است.');
        }

    }

    /**
     * Display the specified resource.
     *
     * @param ShowBookmarkRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(ShowBookmarkRequest $request)
    {
        return success('نمایش بوکمارک ها با موفقیت انجام شد.', $this->bookmarkService->show($request->input('type'),$request->user()->id));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateBookmarkRequest $request
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBookmarkRequest $request)
    {
        $inputs = request()->except('id');
        $update = $this->bookmarkService->updateAndFetch(request('id'), $inputs);
        if ($update) {
            return success('بوکمارک با موفقیت آپدیت شد.', $update);
        } else {
            return failed('خطایی رخ داده است.');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyBookmarkRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(DestroyBookmarkRequest $request)
    {
        $input=[];
        $request->has('product_id') ? $input["product_id"] = $request->input('product_id') : false;
        $request->has('package_id') ? $input["package_id"] = $request->input('package_id') : false;
        $delete = $this->bookmarkService->deleteByProductId($input);
        if ($delete) {
            return success('بوکمارک با موفقیت حذف شد.', $delete);
        } else {
            return failed('خطایی رخ داده است.');
        }
    }

    public function countBookmarkByType(Request $request)
    {
        return success('نمایش تعداد بوکمارک ها بر اساس تایپ با موفقیت شد.', $this->bookmarkService->countBookmarkByType($request->user()->id));
    }
}
