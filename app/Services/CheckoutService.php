<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 05/01/2022
 * Time: 12:05 PM
 */

namespace App\Services;


use App\Repositories\Checkout\CheckoutRepositoryInterface;
use Illuminate\Http\Request;

class CheckoutService extends BaseService
{
    /**
     * CheckoutService constructor.
     * @param CheckoutRepositoryInterface $repository
     */
    public function __construct(CheckoutRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param $userId
     * @return mixed
     */
    public function sumPrice($userId)
    {
        return $this->repository->sumPrice($userId);
    }
}