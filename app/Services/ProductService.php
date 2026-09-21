<?php

namespace App\Services;

use App\Enums\CommentStatusEnum;
use App\Enums\ProductTypeEnum;
use App\Enums\ProductStatusEnum;
use App\Models\Product;
use App\Repositories\Product\ProductRepository;
use App\Repositories\Product\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ProductService extends BaseService
{

    /**
     * ProductService constructor.
     *
     * @param ProductRepositoryInterface $repository
     */
    public function __construct(ProductRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param array $attributes
     * @param array $categories
     * @param array $creators
     * @param array $tags
     *
     * @param array $images
     * @return Model
     */
    public function createWithRelations(array $attributes, array $categories, array $creators, array $tags, array $images): Model
    {

        return $this->repository->createWithRelations($attributes, $categories, $creators, $tags, $images);
    }

    /**
     * @param int $productId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findApprovedComments(int $productId)
    {
        return $this->repository->findApprovedComments($productId);
    }


    /**
     * @param int $id
     * @param $windowsPlayerStatus
     * @return mixed
     */
    public function price(int $id, $windowsPlayerStatus)
    {
        return $this->repository->price($id, $windowsPlayerStatus);
    }

    /**
     * @param Request $request
     * @param $type
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function readAll(Request $request, $type)
    {

        return $this->repository->readAll($request, $type);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function readSeller(Request $request)
    {
        return $this->repository->readSeller($request);
    }

    /**
     * @param int $id
     * @return Model|null
     */
    public function show(int $id): ?Model
    {
        return $this->repository->show($id);
    }


    /**
     * @param array $ids
     * @return Model|null
     */
    public function getProductsByList($ids)
    {
        return $this->repository->getProductsByList($ids);
    }

    /**
     * @param array $productId
     * @return mixed
     */
    public function checkProductIsBook(array $productId)
    {
        return $this->repository->checkProductIsBook($productId);
    }


    /**
     * @param int $id
     * @param $type
     * @return mixed
     */
    public function filterByCategory(int $id, $type)
    {
        return $this->repository->filterByCategory($id, $type);
    }

    /**
     * @param string $key
     * @param string $type
     * @return mixed
     */
    public function search(string $key, string $type, string $searchIn = 'all')
    {
        return $this->repository->search($key, $type, $searchIn);
    }

    /**
     * @param int $product_id
     * @return mixed
     */
    public function checkIsUsedCreditCode(int $product_id)
    {
        return $this->repository->checkIsUsedCreditCode($product_id);
    }

    /**
     * @param $id
     * @return mixed
     */
    public function similarProduct($id)
    {
        return $this->repository->similarProduct($id);
    }

    /**
     * @param $id
     * @return mixed
     */
    public function recommendedProduct($id)
    {
        return $this->repository->recommendedProduct($id);
    }

    /**
     * @param $id
     * @return mixed
     */
    public function hasBookmarkForThisUser($id)
    {
        return $this->repository->hasBookmarkForThisUser($id);
    }

    /**
     * @param int $id
     * @param array $attributes
     * @param array $creators
     * @param array $tags
     * @param array $categories
     * @param array $images
     * @return mixed
     */
    public function updateWithRelations(int $id, array $attributes, array $creators, array $tags, array $categories, array $images)
    {
        return $this->repository->updateWithRelations($id, $attributes, $creators, $tags, $categories, $images);

    }

    /**
     * @return array
     */
    public function types()
    {
        $array = array();
        foreach (ProductTypeEnum::toArray() as $key => $label) {
            if ($key != 'article' && $key != 'all') {
                $result['name'] = $label;
                $result['types'] = $key;
                array_push($array, $result);
            }
        }
        return $array;
    }

    /**
     * @param $imageIds
     * @param $productId
     * @return mixed
     */
    public function syncImage($imageIds, $productId)
    {
        return $this->repository->syncImage($imageIds, $productId);
    }

    /**
     * @param $inputs
     * @param $categoriesId
     * @return mixed
     */
    public function showByPublisherId($inputs, $categoriesId)
    {
        return $this->repository->showByPublisherId($inputs, $categoriesId);
    }

    /**
     * @param $id
     * @return mixed
     */
    public function incrementView($id)
    {
        return $this->repository->incrementView($id);
    }

    /**
     * @param $productId
     * @return mixed
     */
    public function checkProductWindowsPlayer($productId)
    {
        return $this->repository->checkProductWindowsPlayer($productId);
    }

    /**
     * @param array $productIds
     * @return mixed
     */
    public function getWindowsPlayerCourse(array $productIds)
    {
        return $this->repository->getWindowsPlayerCourse($productIds);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function getAll(Request $request)
    {
        return $this->repository->getAll($request);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function getDashboardInformation(Request $request)
    {
        return $this->repository->getDashboardInformation($request);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function getMostSaleInformation(Request $request)
    {
        return $this->repository->mostSaleInformation($request);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function getViewsInformation(Request $request)
    {
        return $this->repository->getViewsInformation($request);
    }

    /**
     * @param $productIds
     * @return mixed
     */
    public function getProductsViews($productIds)
    {
        return $this->repository->getProductsViews($productIds);
    }

    /**
     * @param $productId
     * @return mixed
     */
    public function checkUserHasThisProduct($productId)
    {
        return $this->repository->checkUserHasThisProduct($productId);
    }

    public function getVipProductIds()
    {
        return $this->repository->getVipProductIds();
    }

    /**
     * Search products based on various criteria
     *
     * @param array $filters
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function searchProducts(array $filters)
    {
        $query = Product::query()->with(['categories', 'creators', 'tags', 'images']);

        // جستجو بر اساس نام یا توصیف
        if (!empty($filters['search'])) {
            $searchTerm = $filters['search'];
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                    ->orWhere('description', 'like', '%' . $searchTerm . '%');
            });
        }

        // فیلتر بر اساس دسته‌بندی
        if (!empty($filters['category_id'])) {
            $query->whereHas('categories', function ($q) use ($filters) {
                $q->where('categories.id', $filters['category_id']);
            });
        }

        // فیلتر بر اساس وضعیت
        if (!empty($filters['status'])) {
            $status = $filters['status'] == 'enable'
                ? ProductStatusEnum::ENABLE()->value
                : ProductStatusEnum::DISABLE()->value;
            $query->where('status', $status);
        }

        if (!empty($filters['type'])) $query->catalogType($filters['type']);

        // فیلتر بر اساس محدوده قیمت
        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', (float) $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', (float) $filters['max_price']);
        }

        // مرتب‌سازی
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';

        // اعتبارسنجی فیلدهای مرتب‌سازی برای جلوگیری از SQL injection
        $allowedSortFields = ['title', 'price', 'created_at', 'updated_at'];
        $allowedSortOrders = ['asc', 'desc'];

        if (in_array($sortBy, $allowedSortFields) && in_array($sortOrder, $allowedSortOrders)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            // مرتب‌سازی پیش‌فرض در صورت وجود فیلد غیرمجاز
            $query->orderBy('created_at', 'desc');
        }

        return $query;
    }


}
