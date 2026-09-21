<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Enums\ProductStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\admin\product\DeleteProductRequest;
use App\Http\Requests\admin\product\PublishStatusRequest;
use App\Http\Requests\admin\product\StoreProductRequest;
use App\Http\Requests\admin\product\UpdateProductRequest;
use App\Http\Requests\admin\product\ShowProductRequest;
use App\Services\ProductService;
use Illuminate\Http\Request;
use App\Traits\StoreImage;
use App\Http\Resources\ProductResource;

class ProductController extends Controller
{
	use StoreImage;
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $type=null;
        return success('show products successfully',$this->productService->readAll($request,$type));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreProductRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreProductRequest $request)
    {
        $attributes=$request->except([
           'tags',
           'creators',
           'categories',
            'images'
        ]);


        $attributes["user_id"]=$request->user()->id;
        $images=uploadFileBase64();
	//dd($images);
	$image = $this->StoreUploadedImageInDataBase(["path"=>$images]);

        $create=$this->productService->createWithRelations($attributes,$request->input('categories'),$request->input('creators'),$request->input('tags'),[$image->id]);
        if ($create){
            return success('product show successfully',$create);
        }else{
            return failed('An Unknown Error Happened');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param ShowProductRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(ShowProductRequest $request)
    {

        return success('product show successfully',$this->productService->show($request->input('product_id')));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param UpdateProductRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateProductRequest $request)
    {
        $attributes = $request->except(['tags', 'creators', 'categories', 'images', 'file', 'product_id']);
        $createdFiles = [];
        try {
            $update = \Illuminate\Support\Facades\DB::transaction(function () use ($request, $attributes, &$createdFiles) {
                $imageIds = [];
                $payload = $request->input('file');
                $images = $request->input('images');
                if (!$payload && is_string($images) && str_starts_with($images, 'data:')) $payload = $images;
                if (!$payload && is_array($images) && isset($images[0]) && is_string($images[0]) && str_starts_with($images[0], 'data:')) $payload = $images[0];
                if ($payload) {
                    $path = uploadFileBase64(null, $payload, $createdFiles);
                    $imageIds[] = $this->StoreUploadedImageInDataBase(['path' => $path])->id;
                }
                return $this->productService->updateWithRelations($request->input('product_id'), $attributes,
                    $request->input('creators', []), $request->input('tags', []), $request->input('categories', []), $imageIds);
            });
        } catch (\Throwable $exception) {
            foreach ($createdFiles as $path) \Illuminate\Support\Facades\File::delete($path);
            throw $exception;
        }
        return success('update Product Successfully', $update);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DeleteProductRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DeleteProductRequest $request)
    {

        return success('product deleted successfully',$this->productService->delete($request->input('product_id')));
    }

    public function publishingStatus(PublishStatusRequest $request)
    {
        $request->input('status') == 0 ? $inputs["status"] = ProductStatusEnum::DISABLE()->value : $inputs["status"] = ProductStatusEnum::ENABLE()->value;
        return success('Publish Of Product Change Successfully' , $this->productService->updateAndFetch($request->input('product_id'), $inputs));
    }

    public function getAll(Request $request)
    {
        return success('All Product Successfully Added',$this->productService->getAll($request));
    }


    /**
     * Search products based on various criteria
     *
     * @OA\Get(
     *     path="/api/v1/external/products/search",
     *     summary="Search products with advanced filters",
     *     description="Search products with multiple filtering options including name, category, status, price range, and sorting",
     *     tags={"External Products"},
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Search keyword in product name or description",
     *         required=false,
     *         @OA\Schema(type="string", example="laptop")
     *     ),
     *     @OA\Parameter(
     *         name="category_id",
     *         in="query",
     *         description="Filter by category ID",
     *         required=false,
     *         @OA\Schema(type="integer", example=5)
     *     ),
     *     @OA\Parameter(
     *         name="status",
     *         in="query",
     *         description="Filter by product status",
     *         required=false,
     *         @OA\Schema(type="string", enum={"enable", "disable"}, example="enable")
     *     ),
     *     @OA\Parameter(
     *         name="min_price",
     *         in="query",
     *         description="Minimum price filter",
     *         required=false,
     *         @OA\Schema(type="number", format="float", example=10000)
     *     ),
     *     @OA\Parameter(
     *         name="max_price",
     *         in="query",
     *         description="Maximum price filter",
     *         required=false,
     *         @OA\Schema(type="number", format="float", example=500000)
     *     ),
     *     @OA\Parameter(
     *         name="sort_by",
     *         in="query",
     *         description="Field to sort by",
     *         required=false,
     *         @OA\Schema(type="string", enum={"name", "price", "created_at", "updated_at"}, example="price")
     *     ),
     *     @OA\Parameter(
     *         name="sort_order",
     *         in="query",
     *         description="Sort order direction",
     *         required=false,
     *         @OA\Schema(type="string", enum={"asc", "desc"}, example="desc")
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Number of items per page",
     *         required=false,
     *         @OA\Schema(type="integer", minimum=1, maximum=100, example=15)
     *     ),
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number",
     *         required=false,
     *         @OA\Schema(type="integer", minimum=1, example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Products search results"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="data", type="array",
     *                     @OA\Items(ref="#/components/schemas/ProductResource")
     *                 ),
     *                 @OA\Property(property="meta", type="object",
     *                     @OA\Property(property="current_page", type="integer", example=1),
     *                     @OA\Property(property="per_page", type="integer", example=15),
     *                     @OA\Property(property="total", type="integer", example=100),
     *                     @OA\Property(property="last_page", type="integer", example=7)
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Internal server error",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Failed to search products"),
     *             @OA\Property(property="error", type="string", example="Internal server error")
     *         )
     *     )
     * )
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 15);
            $page = $request->get('page', 1);

            $products = $this->productService->searchProducts(
                $request->only([
                    'search',
                    'category_id',
                    'status',
                    'type',
                    'min_price',
                    'max_price',
                    'sort_by',
                    'sort_order'
                ])
            )->paginate($perPage, ['*'], 'page', $page);

            return response()->json([
                'status' => true,
                'message' => 'Products search results',
                'data' => [
                    'data' => ProductResource::collection($products),
                    'meta' => [
                        'current_page' => $products->currentPage(),
                        'per_page' => $products->perPage(),
                        'total' => $products->total(),
                        'last_page' => $products->lastPage(),
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Product search error: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Failed to search products',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
}
