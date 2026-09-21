<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 3:03 PM
 */

namespace App\Repositories\SearchHistory;


use Illuminate\Database\Eloquent\Model;

interface SearchHistoryRepositoryInterface
{

    /**
     * @param int $userId
     * @return mixed
     */
    public function showHistory(int $userId);
}
