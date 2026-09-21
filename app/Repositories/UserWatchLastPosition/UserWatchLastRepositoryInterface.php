<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 27/11/2021
 * Time: 02:38 PM
 */

namespace App\Repositories\UserWatchLastPosition;


interface UserWatchLastRepositoryInterface
{
    public function show($episodeId,$userId);

    public function thereIsEpisodeWithThisUserId($attributes);

}