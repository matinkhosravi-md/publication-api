<?php

namespace App\Repositories\Advertisement;

use App\Enums\AdvertisementTypeEnum;
use App\Models\Advertisement;
use App\Repositories\BaseRepository;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AdvertisementRepository extends BaseRepository implements AdvertisementRepositoryInterface
{
    /**
     * @param Advertisement $model
     */
    public function __construct(Advertisement $model)
    {
        parent::__construct($model);
    }

    /**
     * @param Request $request
     * @param null $perPage
     * @return LengthAwarePaginator
     */
    public function read($request, $perPage = null): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->model->query()
            ->with(['advertisementBanners.field', 'advertisementVideos'])
            ->where('user_id', $request->user()->id)
            ->paginate();
    }

    /**
     * @param array $attributes
     * @param array $relation
     * @param array $product_ids
     * @return Model
     */
    public function createWithRelations(array $attributes, array $relation, array $product_ids = null): Model
    {
        $advertisement = $this->model->query()->create($attributes);
        $relationName = 'advertisement' . ucfirst($attributes["type"]) . 's';
        $advertisementRelation = $advertisement->$relationName()->create($relation);
        if ($attributes["type"] == AdvertisementTypeEnum::VIDEO()->value)
            $advertisementRelation->products()->attach($product_ids);
        return $advertisement;
    }

    /**
     * @param $advertisementId
     * @param $userId
     * @return \Illuminate\Database\Eloquent\Builder|Model|object|null
     */
    public function show($advertisementId, $userId = null)
    {
        $advertisement = $this->model->query()
            ->with(['advertisementBanners.field', 'advertisementVideos']);
        if ($userId != null)
            $advertisement = $advertisement->where('user_id', $userId);
        return $advertisement->where('id', $advertisementId)->first();
    }

    /**
     * @param $advertisementId
     * @param $attributes
     * @return mixed
     */
    public function updateWithRelation($advertisementId, $attributes)
    {
        $advertisement = $this->find($advertisementId);
        return $advertisement->advertisementBanners()->update($attributes);
    }

    public function readAll(Request $request)
    {
        $advertisements = $this->model->query()->with(['advertisementBanners.field', 'advertisementVideos'])->orderByDesc('id');
        if ($request->has('status'))
            $advertisements = $advertisements->where('status', $request->input('status'));
        if ($request->has('type'))
            $advertisements = $advertisements->where('type', $request->input('type'));
        return $advertisements->paginate();
    }

}
