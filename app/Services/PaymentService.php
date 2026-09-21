<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 9/13/2021
 * Time: 4:27 PM
 */

namespace App\Services;


use App\Enums\PaymentDriverEnum;
use App\Enums\ProductTypeEnum;
use App\Repositories\BaseRepository;
use App\Repositories\Basket\BasketRepositoryInterface;
use App\Repositories\Payment\PaymentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class PaymentService extends BaseService
{
    /**
     * ProductService constructor.
     *
     * @param PaymentRepositoryInterface $repository
     */
    public function __construct(PaymentRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function showByTransactionId(Request $request)
    {
        return $this->repository->showByTransactionId($request);
    }

    /**
     * @param $payment
     * @param $attributes
     * @return mixed
     */
    public function updatePaymentWithRelation($payment, $attributes)
    {
        return $this->repository->updatePaymentWithRelation($payment, $attributes);
    }

    public function getProductIdOfPayment($paymentId)
    {
        return $this->repository->getProductIdOfPayment($paymentId);
    }

    public function getUserIdOfPayment($paymentId)
    {
        return $this->repository->getUserIdOfPayment($paymentId);
    }

    public function getWindowsPlayerProductIdOfPayment($paymentId)
    {
        return $this->repository->getWindowsPlayerProductIdOfPayment($paymentId);
    }

    public function readAll($perPage, $status)
    {
        return $this->repository->readAll($perPage, $status);
    }

    public function show($paymentId)
    {
        return $this->repository->show($paymentId);
    }

    /**
     * @return mixed
     */
    public function getPaymentOfToday()
    {
        return $this->repository->getPaymentOfToday();
    }


    /**
     * @return mixed
     */
    public function getPaymentOfLastMonth()
    {
        return $this->repository->getPaymentOfLastMonth();
    }

    public function saleReport(Request $request)
    {
        return $this->repository->saleReport($request);
    }

    public function getDashboardInformation(Request $request)
    {
        return $this->repository->getDashboardInformation($request);
    }

    public function getPublisherDashboardInformation(Request $request)
    {
        return $this->repository->getPublisherDashboardInformation($request);
    }

//    public function read($userId)
//    {
//        return $this->repository->read($userId);
//    }

    public function getSubscriptionId($paymentId)
    {
        return $this->repository->getSubscriptionId($paymentId);
    }


    /**
     * @return array
     */
    public function types()
    {
        $array = array();
        foreach (PaymentDriverEnum::toArray() as $key => $label) {
            if ($key === 'fake' && !config('payment.fake_enabled')) continue;
            $result['name'] = $label;
            $result['driver'] = $key;
            $result["icon"]=PaymentDriverEnum::icons(strtoupper($key));
            array_push($array, $result);
        }
        return $array;
    }

}
