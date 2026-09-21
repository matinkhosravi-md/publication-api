<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 04/01/2022
 * Time: 09:47 AM
 */

namespace App\Repositories\Wordpress;


use App\Models\WordpressSync;
use App\Repositories\BaseRepository;

class WordpressRepository extends BaseRepository implements WordpressRepositoryInterface
{

    public function __construct(WordpressSync $model)
    {
        parent::__construct($model);
    }

    /**
     * @param $wordpressId
     * @param $type
     * @return \Illuminate\Support\Collection
     */
    public function findByWordpressId(array $wordpressId,string $type)
    {
        return $this->model->query()->whereIn('wordpress_id', $wordpressId)->where('type',$type)->get()->pluck('product_id')->toArray();
    }
}