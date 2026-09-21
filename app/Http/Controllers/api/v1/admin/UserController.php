<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\user\DeleteUserRequest;
use App\Http\Requests\admin\user\ShowUserRequest;
use App\Http\Requests\admin\user\StoreUserRequest;
use App\Http\Requests\admin\user\UpdateUserRequest;
use App\Services\UserProductService;
use App\Services\UserService;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\Request;
use App\Http\Resources\UserResource;
use App\Http\Resources\ProductResource;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService,UserProductService $userProductService)
    {
        $this->userService = $userService;
        $this->userProductService = $userProductService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return success('User Show Successfully', $this->userService->readAll($request));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreUserRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreUserRequest $request)
    {
        $inputs = $request->all();
        $store = $this->userService->create($inputs);
        if ($store) {
            return success('User Create Successfully', $store);
        } else {
            return failed('An Unknown Error is Happened', 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param ShowUserRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowUserRequest $request)
    {
        return success('User Show Successfully', $this->userService->show($request->input('user_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateUserRequest $request
     * @param Filesystem $filesystem
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateUserRequest $request,Filesystem $filesystem)
    {
        $inputs = $request->except(['user_id','file']);
        if ($request->hasFile('file')) {
            $inputs["avatar"] = uploadFile($filesystem);
        }
        $update = $this->userService->updateAndFetch($request->input('user_id'), $inputs);
        if ($update) {
            return success('User Update Successfully', $update);
        } else {
            return failed('An Unknown Error is Happened', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DeleteUserRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DeleteUserRequest $request)
    {
        $delete = $this->userService->delete($request->input('user_id'));
        if ($delete) {
            return success('User Deleted Successfully', $delete);
        } else {
            return failed('An Unknown Error is Happened', 500);
        }
    }

    public function search(Request $request)
    {
        try {
            $phone = $request->get('phone');

            if (!$phone) {
                return response()->json([
                    'status' => false,
                    'message' => 'Phone number is required',
                ], 400);
            }

            // می‌تونه Collection یا Model برگرده بسته به پیاده‌سازی سرویس/ریپازیتوری
            $result = $this->userService->searchUserByPhone($phone);

            // normalize کن به Collection برای ساده‌تر کردن پردازش
            if ($result instanceof \Illuminate\Database\Eloquent\Model) {
                $users = collect([$result]);
            } elseif ($result instanceof \Illuminate\Support\Collection) {
                $users = $result;
            } else {
                // اگه چیزی برنگردونده باشه یا شکل غیرمنتظره‌ای باشه
                $users = collect();
            }

            if ($users->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not found',
                    'data' => [],
                ], 404);
            }

            // تبدیل هر کاربر به آرایه با UserResource
            $items = $users->map(function ($user) use ($request) {
                return (new \App\Http\Resources\UserResource($user))->toArray($request);
            })->values();

            return response()->json([
                'status' => true,
                'message' => 'Users found',
                'data' => [
                    'items' => $items,
                    'count' => $items->count(),
                ],
            ], 200);

        } catch (\Exception $e) {
            \Log::error('User search error: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Failed to search user',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    public function showProducts(int $userId)
    {
        try {
            $products = $this->userProductService->getUserProducts($userId);

            return response()->json([
                'status' => true,
                'message' => 'User products retrieved',
                'data' => ProductResource::collection($products),
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to retrieve user products: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Failed to retrieve user products',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error',
            ], 500);
        }
    }







}
