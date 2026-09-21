<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 9/13/2021
 * Time: 4:51 PM
 */

namespace App\Repositories\Payment;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface PaymentRepositoryInterface
{
    /**
     * @param Request $request
     * @return mixed
     */
    public function showByTransactionId(Request $request);

    /**
     * @param $payment
     * @param $attributes
     * @return mixed
     */
    public function updatePaymentWithRelation( Model $payment, $attributes);

    public function getUserIdOfPayment($paymentId);

    public function getProductIdOfPayment($paymentId);

    /**
     * @param $paymentId
     * @return mixed
     */
    public function getWindowsPlayerProductIdOfPayment($paymentId);

    public function getSubscriptionId($paymentId);
}
