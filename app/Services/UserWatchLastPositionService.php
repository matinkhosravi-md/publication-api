<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 27/11/2021
 * Time: 02:37 PM
 */

namespace App\Services;


use App\Repositories\UserWatchLastPosition\UserWatchLastRepositoryInterface;

class UserWatchLastPositionService extends BaseService
{
    public function __construct(UserWatchLastRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function show($episodeId,$userId)
    {
        return $this->repository->show($episodeId,$userId);
    }

    public function thereIsEpisodeWithThisUserId($attributes)
    {
        return $this->repository->thereIsEpisodeWithThisUserId($attributes);
    }

}