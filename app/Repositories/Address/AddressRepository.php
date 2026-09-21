<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 9:59 AM
 */

namespace App\Repositories\Address;


use App\Models\Address;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;

class AddressRepository extends BaseRepository implements AddressRepositoryInterface
{
    /**
     * CategoryRepository constructor.
     *
     * @param Address $model
     */
    public function __construct(Address $model)
    {
        parent::__construct($model);
    }

    /**
     * @param int $id
     * @param $userId
     * @return Model
     */
    public function show(int $id, $userId): Model
    {
        return $this->model->query()->select(['title', 'priority', 'created_at', 'id','address'])->where('id', $id)->where('user_id', $userId)->first();
    }

    /**
     * @param int $id
     * @param $attribute
     * @return bool
     */
    public function addressBecomePriority(int $id, $attribute): bool
    {
        return !!$this->updateAndFetch($id, $attribute);
    }

    /**
     * @param $userId
     * @return int
     */
    public function countAddressByUserId($userId)
    {
        return $this->model->query()->where('user_id', $userId)->count();
    }

    /**
     * @param $userId
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function readByUserId($userId)
    {
        return $this->model->query()->select(['title', 'priority', 'created_at', 'id','address'])->where('user_id', $userId)->get()->map(function ($item, $key) {
            $item->addressNumber = $key + 1;
            return $item;
        });
    }

    /**
     * @param $id
     * @return \Illuminate\Database\Eloquent\Builder|Model|object|null
     */
    public function showById($id)
    {
        return $this->model->query()->where('id', $id)->with('user')->first();
    }
}
