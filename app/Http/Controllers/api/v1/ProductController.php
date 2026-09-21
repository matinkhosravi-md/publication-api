<?php

namespace App\Http\Controllers\api\v1;

use App\Enums\ProductStatusEnum;
use App\Enums\ProductTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\admin\Product\PublishStatusRequest;
use App\Http\Requests\product\IndexProductRequest;
use App\Http\Requests\product\ProductCategoryRequest;
use App\Http\Requests\product\RecommendedProductRequest;
use App\Http\Requests\product\ShowProductRequest;
use App\Http\Requests\product\SimilarProductRequest;
use App\Models\Course;
use App\Models\Episode;
use App\Models\Product;
use App\Services\ProductService;
use App\Traits\FieldCategoryRelationForPublisher;
use App\Traits\getProductSample;
use App\Traits\PublisherShowProductType;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use FieldCategoryRelationForPublisher, PublisherShowProductType, getProductSample;
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param IndexProductRequest $request
     * @return \Illuminate\Http\Response
     */
    public function index(IndexProductRequest $request)
    {
        $type = 'user';
        $response = '';
        if ($request->input('type') == 'sell') {
            $response = $this->productService->readSeller($request);
        } elseif ($request->input('type') == 'newest') {
            $response = $this->productService->readAll($request, $type);
        }
        return success('product show successfully', $response);
    }

    /**
     * Display the specified resource.
     *
     * @param ShowProductRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowProductRequest $request)
    {
        $sample_file_name = '';
        $products = $this->productService->show($request->input('id'));
        $sampleProduct = $products->sampleProduct();
        if ($sampleProduct && in_array($sampleProduct->type, ['book', 'e-book'])) {
            $sample_file_name = $sampleProduct->courses->first()?->episodes->first()?->book?->sample_file_name ?? '';
        }
        $related = $products->relatedBook();
        $products->setAttribute('related_version', $related ? [
            'id' => $related->id, 'title' => $related->title, 'type' => $related->type,
            'book_format' => $related->book_format, 'images' => $related->images,
            'price' => $related->price, 'price_after_discount' => $related->price_after_discount,
        ] : null);
        $products->setAttribute('sample_product_id', $sample_file_name ? $sampleProduct->id : null);
        $windows_player_show = $this->productService->checkProductWindowsPlayer($request->input('id'));
        $this->productService->incrementView($request->input('id'));
        return success('product show successfully',
            [
                 'product' => $products
                , 'bookmark' => $this->productService->hasBookmarkForThisUser($request->input('id'))
                , 'filename' => $sample_file_name
                , 'windows_player_show' => $windows_player_show
            ]
        );
    }

    /**
     * @param ShowProductRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function showSampleOfProduct(ShowProductRequest $request)
    {
        $file_name = '';
        $product = $this->productService->show($request->input('id'))->sampleProduct();
        abort_unless($product, 404);
        $episode = $product->courses->first()?->episodes->first();
        abort_unless($episode, 404);
        $type = in_array($episode->type, ['book', 'article']) ? 'book' : $episode->type;
        $media = $episode->{$type}()->first();
        $file_name = $media?->sample_file_name;
        abort_unless($file_name, 404);

        return success('sample product show successfully', [
                'episodeId' => $episode->id,
                'filename' => $file_name,
                'type' => $type
            ]
        );
    }

    /**
     * @param ProductCategoryRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function filterByCategory(ProductCategoryRequest $request)
    {
        $type = '';
        if ($request->has('type'))
            $type = $request->input('type');
        return success('product show successfully', $this->productService->filterByCategory($request->input('id'), $type));
    }

    public function similarProduct(SimilarProductRequest $request)
    {
        return success('Similar Product Successfully Showed', $this->productService->similarProduct($request->input('id')));
    }

    public function recommendedProduct(RecommendedProductRequest $request)
    {
        return success('Recommended Product Successfully Showed', $this->productService->recommendedProduct($request->input('id')));
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function showTypeOfProducts()
    {
        return success('Product Type Show Successfully', $this->productService->types());
    }

    /**
     * @param Request $request
     * @return \Illuminate\Support\Collection
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function showByPublisherId(Request $request)
    {
        $products = new Collection();
        if ($request->has('field_id'))
            $categoriesId = $this->findCategoryRelatedToField($request->input('field_id'));
        foreach (ProductTypeEnum::toValues() as $label) {
            if ($label != 'article' && $label != 'all') {
                $product = Product::query()->scopes('status')->where('publisher_id', '=', 1)->where('type', $label)->with('images');
                if ($request->has('field_id'))
                    $product = $product->whereHas('categories', function ($builder) use ($categoriesId) {
                        $builder->whereIn('id', $categoriesId);
                    });
                if ($request->has('type'))
                    $product = $product->where('type', $request->input('type'));
                $product = $product->limit(5)->get();
                $products->push($product);
            }
        }
        $products = $products->flatten();
        $productTypes = $this->productType();
        return success('Product Show Successfully', compact('products', 'productTypes'));
    }


}
