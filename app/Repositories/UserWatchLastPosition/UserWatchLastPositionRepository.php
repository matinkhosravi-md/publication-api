<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 27/11/2021
 * Time: 02:38 PM
 */

namespace App\Repositories\UserWatchLastPosition;


use App\Models\UserWatchLastPosition;
use App\Repositories\BaseRepository;

class UserWatchLastPositionRepository extends BaseRepository implements UserWatchLastRepositoryInterface
{
    public function __construct(UserWatchLastPosition $model)
    {
        parent::__construct($model);
    }

    public function show($episodeId,$userId)
    {
        return $this->model->query()->where('episode_id',$episodeId)->where('user_id',$userId)->first();
    }

    public function thereIsEpisodeWithThisUserId($attributes)
    {
        return $this->model->query()
            ->where('episode_id',$attributes['episode_id'])
            ->where('user_id',$attributes['user_id'])
            ->first();
    }
}