<?php

namespace App\Repositories;

use App\Enums\ProductStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class BaseRepository implements EloquentRepositoryInterface
{
    /**
     * @var Model
     */
    public $model;


    /**
     * BaseService constructor.
     *
     * @param $model
     */
    public function __construct($model)
    {
        $this->model = $model;
    }


    /**
     * @param int $id
     * @param array $attributes
     *
     * @return bool
     */
    public function update(int $id, array $attributes): bool
    {
        return $this->model->query()
            ->where('id', $id)
            ->update($attributes);
    }


    /**
     * @param int $id
     * @return Model|null
     */
    public function find(int $id): ?Model
    {
        return $this->model->query()->findOrFail($id);
    }

    /**
     * @param array $attributes
     * @return Model
     */
    public function create(array $attributes): Model
    {
        return $this->model::query()->create($attributes);
    }

    /**
     * @param int $id
     * @return mixed
     */
    public function delete(int $id)
    {
        return $this->model->query()->where('id', $id)->delete();
    }


    /**
     * @param Request $request
     * @param $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function read($request, $perPage)
    {
        return $this->model->query()->where('user_id', $request->user()->id)->orderByDesc('id')->paginate($perPage, '*', '', $request->query('page'));
    }

    /**
     * @param int $id
     * @param array $attributes
     * @return Model|null
     */
    public function updateAndFetch(int $id, array $attributes): ?Model
    {
        if ($this->update($id, $attributes)) {
            return $this->find($id);
        }

        return null;
    }

    public function search(string $key, string $type): array
    {
        $filter = function ($query) use ($type) {
            $query->status()->parent();
            if ($type !== '') $query->catalogType($type);
        };
        $result = $this->model->query()->whereHas('products', $filter)
            ->with(['products' => $filter, 'products.images']);
        $result->where('name', 'LIKE', "%{$key}%");
        if ($result->count() > 0) {
            $products = $result->get()->map(function ($item, $key) {
                return $item->products[0];
            });
            return $products->unique()->toArray();
        }
        return [];
    }
}
