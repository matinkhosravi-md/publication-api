<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 2:59 PM
 */

namespace App\Repositories\Rate;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface RateRepositoryInterface
{
    /**
     * @param Request $request
     * @param array $productIds
     * @return mixed
     */
    public function show(Request $request, array $productIds);
    /**
     * @param int $productId
     * @return mixed
     **/
    public function countRateOfProduct(int $productId);

    /**
     * @param int $id
     * @param int $range
     * @return mixed
     */
    public function getAverageOfRateRange(int $id, int $range);

    /**
     * @param int $id
     * @return mixed
     */
    public function getAverageRateOfProduct(int $id);

    /**
     * @param array $input
     * @return mixed
     */
    public function createOrUpdate(array $input);



}
