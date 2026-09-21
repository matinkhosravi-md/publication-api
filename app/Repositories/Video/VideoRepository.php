<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 9/11/2021
 * Time: 7:15 PM
 */

namespace App\Repositories\Video;


use App\Models\Video;
use App\Repositories\BaseRepository;

class VideoRepository extends BaseRepository implements VideoRepositoryInterface
{
    /**
     * BasketService constructor.
     * @param Video $model
     */
    public function __construct(Video $model)
    {
        parent::__construct($model);
    }

    public function findEpisodeIdByFilename($filename)
    {
        return $this->model->query()->where('file_name',$filename)->orWhere('sample_file_name',$filename)->first();
    }
}
