<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\search\SearchByTrendRequest;
use App\Http\Requests\search\SearchHistoryRequest;
use App\Services\SearchHistoryService;
use App\Traits\SearchByKey;
use App\Traits\trendForSearch;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use PHPUnit\Util\RegularExpression;

class SearchController extends Controller
{
    use SearchByKey, trendForSearch;

    protected $key;
    protected $type;
    protected $filter;
    protected $sort;
    protected $searchHistory;

    /**
     * SearchController constructor.
     * @param SearchHistoryService $searchHistoryService
     */
    public function __construct(SearchHistoryService $searchHistoryService)
    {
        $this->key = '';
        $this->type = '';
        $this->searchHistory = $searchHistoryService;
    }


    /**
     * @param SearchHistoryRequest $request
     * @return JsonResponse
     * @throws BindingResolutionException
     */
    public function search(SearchHistoryRequest $request)
    {
        if ($request->has('key'))
            $this->key = $request->input('key');
        if ($request->has('type'))
            $this->type = $request->input('type');

        // add to Search History table
        $inputs = $request->only([
            'key',
            'type'
        ]);
        $inputs['user_id'] = $request->user()->id;
        $this->searchHistory->create($inputs);

        // Optional narrowing only. Unknown/empty/missing values take the untouched legacy path.
        $scope = $request->input('search_in');
        if (in_array($scope, ['title', 'description', 'creators'], true)) {
            $result = $this->searchProduct($this->key, $this->type, $scope);
            return success(count($result) ? 'result of search' : 'متاسفانه محصولی با این مشخصات وجود ندارد', $result);
        }

        $arrayProduct = array();
        $product = $this->searchProduct($this->key, $this->type);
        $package = $this->searchPackage($this->key, $this->type);
        $arrayProduct = array_merge($product, $package);
        $category = $this->searchCategory($this->key, $this->type);
        $arrayProduct = array_merge($arrayProduct, $category);
        $creators = $this->searchCreator($this->key, $this->type);
        $arrayProduct = array_merge($arrayProduct, $creators);
        $publishers = $this->searchPublisher($this->key, $this->type);
        $arrayProduct = array_merge($arrayProduct, $publishers);
        $tag = $this->searchTag($this->key, $this->type);
        $arrayProduct = array_merge($arrayProduct, $tag);
        $result = array_values(array_unique($arrayProduct, SORT_REGULAR));
        if (count($result) > 0)
            return success('result of search', $result);
        return failed('متاسفانه محصولی با این مشخصات وجود ندارد');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function show(Request $request)
    {
        $user = $request->user()->id;
        return success('Search history show successfully', $this->searchHistory->ShowHistory($user));
    }

    /**
     * @param SearchByTrendRequest $request
     * @return JsonResponse
     * @throws BindingResolutionException
     */
    public function searchByTrend(SearchByTrendRequest $request): JsonResponse
    {
        $type = '';
        if ($request->has('type'))
            $type = $request->input('type');

        return success('Product For This Tag Show Successfully', $this->searchProductByTrend($request->input('id'), $type));
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws BindingResolutionException
     */
    public function showTrend(Request $request)
    {
        return success('Trend Show Successfully', $this->trendTag());
    }
}
