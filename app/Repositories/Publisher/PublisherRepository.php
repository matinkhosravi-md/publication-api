<?php

namespace App\Repositories\Publisher;

use App\Enums\ProductStatusEnum;
use App\Enums\UserTypeEnum;
use App\Models\Publisher;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class PublisherRepository extends BaseRepository implements PublisherRepositoryInterface
{
    /**
     * PublisherRepository constructor.
     *
     * @param Publisher $model
     */
    public function __construct(Publisher $model)
    {
        parent::__construct($model);
    }

    /**
     * @param Request $request
     * @param $type
     * @return mixed
     */
    public function readAll(Request $request, $type)
    {


        $publishers = $this->model->query()->with('images')->orderByDesc('id');
	
        if ($type == 'user') {
            if ($request->has('perPage')) {
                if ($request->input('page') <= 2)
                    return $publishers->paginate($request->input('perPage'));
                else
                    return [];
            }
            return $publishers->paginate();
        }
        if ($request->input('all') == false)
            return $publishers->paginate($request->input('perPage'));
        else
            return $publishers->get();

    }

    /**
     * @param array $inputs
     * @param array $categoriesId
     * @param int|null $limit
     * @return mixed
     */
    public function show(array $inputs, array $categoriesId,int $limit=null)
    {
        if ($inputs["field_id"] == 0) {
            $products = $this->model->query()->where('id', $inputs['id'])->with('fields')->with('products', function ($query) use ($inputs,$limit) {
                $products = $query->with('images')->orderByDesc('id')->parent()->where('status','=',ProductStatusEnum::ENABLE()->value);
                if ($inputs["type"] != '')
                    $products = $products->catalogType($inputs["type"]);
                if ($limit!=null)
                    $products=$products->limit($limit);
                return $products;
            });
            return $products->first();
        } else {
            return $this->model->query()->where('id', $inputs['id'])->with('products', function ($query) use ($categoriesId, $inputs,$limit) {
                $products = $query->whereHas('categories', function ($builder) use ($categoriesId) {
                    $builder->whereIn('id', $categoriesId);
                })->with('images')->orderByDesc('id');
                if ($inputs["type"] != '')
                    $products=$products->catalogType($inputs["type"]);
                if ($limit!=null)
                    $products=$products->limit($limit);
                return $products;
            })->first();
        }

    }

    public function showById(int $id)
    {
        return $this->model->query()->where('id', $id)->with(['users:id,role', 'fields.categories.products.images'])->first();
    }

    /**
     * @param $id
     * @return Collection|null
     */
    public function showFieldOfPublisher($id): Collection
    {
        $publisher = $this->find($id);
        return $publisher->fields()->get(['id', 'name']);
    }

    /**
     * @param $publisherId
     * @return \Illuminate\Database\Eloquent\Model|mixed|null
     */
    public function makePublisherVip($publisherId)
    {
        $publisher = $this->find($publisherId);
        $publisher = $publisher->users()->update(['role' => UserTypeEnum::PUBLISHER()->value]);
        return $publisher;
    }

    public function disablePublisherVip($publisherId)
    {
        $publisher = $this->find($publisherId);
        $publisher = $publisher->users()->update(['role' => UserTypeEnum::USER()->value]);
        return $publisher;
    }

    public function saleReport($publisherId)
    {


        $publisher = $this->find($publisherId);
        $publishers = $publisher->with('products.baskets.order.payment')->get()->map(function ($item, $key) {
            return $item->products;
        });
//        $publisherss=$publishers->map(function ($item,$key){
//           return $item->baskets;
//        });
//        $publisher = $publisher->pluck('baskets')->order;
//        $publisher = $publisher->map(function ($item, $key) {
//            return $item->order;
//        });
//        return $publisher->toArray();
//        $publisher->baskets->get();
        return $publishers[0][0]->baskets;
    }

    /**
     * @param $imageIds
     * @param $publisherId
     * @return mixed
     */
    public function syncImage($imageIds, $publisherId)
    {
        $publisher = $this->find($publisherId);
        $publisher->images()->attach($imageIds);
        return $publisher;
    }
}
