<?php

namespace App\Repositories\Tag;

use App\Enums\ProductStatusEnum;
use App\Models\Tag;
use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class TagRepository extends BaseRepository implements TagRepositoryInterface
{
    /**
     * TagRepository constructor.
     *
     * @param Tag $model
     */
    public function __construct(Tag $model)
    {
        parent::__construct($model);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function readAll(Request $request)
    {
        $tags = $this->model->query()->orderByDesc('id');
        if ($request->input('all') == false)
            return $tags->paginate($request->input('perPage'));
        else
            return $tags->get();
    }

    /**
     * @param int $id
     * @return Model|null
     */
    public function show(int $id): Model
    {
        return $this->model->query()->with(['products'])->where('id', $id)->first();
    }

    /*
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function showTrend(): Collection
    {
        return $this->model->query()->where('meta_name', '=', 'trend')->get();
    }

    /**
     * @param $id
     * @param $type
     * @return mixed
     */
    public function searchProductByTrend($id, $type)
    {
        // Physical editions use the existing catalog format scope, including linked books.
        if ($type === 'physical_book') {
            return $this->model->query()->where('id', $id)->with([
                'products' => fn ($query) => $query->status()->physicalBook()->with('images'),
            ])->get()->pluck('products')->flatten();
        }
        $tag = $this->model->query()->where('id', $id)->with('products.images');
        if ($type !== '') {
            $tag = $tag->whereHas('products', function ($q) use ($type) {
                $q->where('type', $type);
            });
        }
        return $tag->get()->pluck('products')->flatten();
    }
}
