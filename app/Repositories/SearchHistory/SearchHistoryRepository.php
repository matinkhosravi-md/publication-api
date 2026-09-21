<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 3:03 PM
 */

namespace App\Repositories\SearchHistory;


use App\Models\SearchHistories;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;

class SearchHistoryRepository extends BaseRepository implements SearchHistoryRepositoryInterface
{
    public function __construct(SearchHistories $model)
    {
        parent::__construct($model);
    }


    /**
     * @param int $userId
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection|Model
     */
    public function showHistory(int $userId)
    {
        return $this->model::query()->where('user_id',$userId)->get();
    }
}
