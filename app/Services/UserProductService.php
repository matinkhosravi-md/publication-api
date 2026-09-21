<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use App\Repositories\UserProduct\UserProductRepositoryInterface;
use Illuminate\Http\Request;

class UserProductService extends BaseService
{
    /**
     * UserProductService constructor.
     *
     * @param UserProductRepositoryInterface $repository
     */
    public function __construct(UserProductRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param int $userId
     * @param array $productIds
     * @return mixed
     */
    public function syncUserProduct(int $userId, array $productIds, bool $vipCustomer): mixed
    {
        return $this->repository->syncUserProduct($userId, $productIds, $vipCustomer);
    }

    /**
     * @param int $userId
     * @param array $productIds
     * @param string $license
     * @return mixed
     */
    public function syncProductLicense(int $userId, array $productIds , string $license): mixed
    {
        return $this->repository->syncProductLicense($userId, $productIds, $license);
    }


    /**
     * @param Request $request
     * @return mixed
     */
    public function readLatest(Request $request): mixed
    {
        return $this->repository->readLatest($request);

    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function readWatchlist(Request $request):mixed
    {
        return $this->repository->readWatchlist($request);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function userHasBuyArray(Request $request): mixed
    {
        return $this->repository->userHasBuyArray($request);
    }

    /**
     * @param $userId
     * @return mixed
     */
    public function getUserInfo($userId): mixed
    {
        return $this->repository->getUserInfo($userId);
    }

    public function getUserProducts(int $userId)
    {
        return $this->repository->getProductsByUserId($userId);
    }


    public function addToLibrary($userId, $productId)
    {
        $user = User::find($userId);
        $product = Product::find($productId);
        if (!$user || !$product) {
            return ['success' => false, 'message' => 'User or product not found', 'code' => 404];
        }
        // Check if already in library
        if ($this->repository->isInLibrary($userId, $productId)) {
            return ['success' => false, 'message' => 'Product already in user\'s library', 'code' => 409];
        }

        $this->repository->attach($userId, $productId);

        return ['success' => true, 'message' => 'Product added successfully'];
    }

    public function removeFromLibrary($userId, $productId)
    {
        $user = User::find($userId);
        $product = Product::find($productId);

        if (!$user || !$product) {
            return ['success' => false, 'message' => 'User or product not found', 'code' => 404];
        }

        // Check if exists in library
        if (!$this->repository->isInLibrary($userId, $productId)) {
            return ['success' => false, 'message' => 'Product not found in user\'s library', 'code' => 404];
        }

        $this->repository->detach($userId, $productId);

        return ['success' => true, 'message' => 'Product removed successfully'];
    }



}
