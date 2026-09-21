<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 16/10/2021
 * Time: 02:34 PM
 */

namespace App\Repositories\Image;


use App\Models\Image;
use App\Repositories\BaseRepository;
use Faker\Provider\Base;
use Illuminate\Http\Request;

class ImageRepository extends BaseRepository implements ImageRepositoryInterface
{

    /**
     * ImageRepository constructor.
     * @param Image $model
     */
    public function __construct(Image $model)
    {
        parent::__construct($model);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function readAll(Request $request)
    {
       return $this->model->query()->orderByDesc('id')->paginate($request->input('perPage'));
    }

    public function show($id)
    {
        return $this->model->query()->with(['products','packages','publishers'])->where('id',$id)->first();
    }


}