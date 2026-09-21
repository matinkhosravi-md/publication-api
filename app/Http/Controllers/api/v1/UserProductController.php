<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Library\StoreLibraryRequest;
use App\Services\UserProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class UserProductController extends Controller
{
    protected $userProductService;
    protected $sort;

    public function __construct(UserProductService $userProductService)
    {
        $this->userProductService = $userProductService;
        $this->sort = "latest";
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        if ($request->has('sort')) {
            $this->sort = $request->input('sort');
        }
        if ($this->sort == "latest") {
            return success('Library Index Successfully', $this->userProductService->readLatest($request));
        } else if ($this->sort == "watchlist") {
            $userWatchlist = $this->userProductService->readWatchlist($request)->toArray();
            $userLatest = $this->userProductService->readLatest($request)->toArray();
            $userMerge = array_merge($userWatchlist, $userLatest);
            $userMerge = array_unique($userMerge, SORT_REGULAR);
            return success('Library Index Successfully', $userMerge);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreLibraryRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreLibraryRequest $request)
    {
        $inputs = $request->input('product_id');
        $create = $this->userProductService->syncUserProduct($request->user()->id, $inputs,0);
        if ($create) {
            return success('Library Store Successfully', $create);
        } else {
            return failed('An Unknown Error Is Happened');
        }
    }


    // Add product to user's library (فعالسازی)
    public function addToLibrary(Request $request, $userId, $productId)
    {
        //dd($userId);
//        $validator = Validator::make($request->all(), [
//            'user_id' => 'required|exists:users,id',
//            'product_id' => 'required|exists:products,id',
//        ]);
//
//        if ($validator->fails()) {
//            return response()->json([
//                'status' => false,
//                'message' => 'Validation failed',
//                'errors' => $validator->errors()
//            ], 422);
//        }

//        dd($this->userProductService->addToLibrary($userId, $productId));
        try {
            $result = $this->userProductService->addToLibrary($userId, $productId);
            if (!$result['success']) {
                return response()->json([
                    'status' => false,
                    'message' => $result['message']
                ], $result['code'] ?? 409);
            }

            return response()->json([
                'status' => true,
                'message' => 'Product added to user\'s library successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Internal server error'
            ], 500);
        }
    }

    // Remove product from user's library (حذف)
    public function removeFromLibrary(Request $request, $userId, $productId)
    {
//        $validator = Validator::make($request->all(), [
//            'user_id' => 'required|exists:users,id',
//            'product_id' => 'required|exists:products,id',
//        ]);
//
//        if ($validator->fails()) {
//            return response()->json([
//                'status' => false,
//                'message' => 'Validation failed',
//                'errors' => $validator->errors()
//            ], 422);
//        }

//        dd($this->userProductService->removeFromLibrary($userId, $productId));
        try {
            $result = $this->userProductService->removeFromLibrary($userId, $productId);

            if (!$result['success']) {
                return response()->json([
                    'status' => false,
                    'message' => $result['message']
                ], $result['code'] ?? 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Product removed from user\'s library successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Internal server error'
            ], 500);
        }
    }


}
