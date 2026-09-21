<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 9/11/2021
 * Time: 3:20 PM
 */

namespace App\Repositories\Sound;


use App\Models\Sound;
use App\Repositories\BaseRepository;

class SoundRepository extends BaseRepository implements SoundRepositoryInterface
{
    /**
     * BasketService constructor.
     * @param Sound $model
     */
    public function __construct(Sound $model)
    {
        parent::__construct($model);
    }

    public function findEpisodeIdByFilename($filename)
    {
        return $this->model->query()->where('file_name',$filename)->orWhere('sample_file_name',$filename)->first();
    }
}
