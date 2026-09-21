<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 9/11/2021
 * Time: 7:16 PM
 */

namespace App\Repositories\Video;


interface VideoRepositoryInterface
{
    public function findEpisodeIdByFilename($episodeId);

}
