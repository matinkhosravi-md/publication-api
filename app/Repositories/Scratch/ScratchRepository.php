<?php

namespace App\Repositories\Scratch;

use App\Models\ScratchProduct;
use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use phpDocumentor\Reflection\Types\Boolean;

class ScratchRepository extends BaseRepository implements ScratchRepositoryInterface
{
    /**
     * @param ScratchProduct $model
     */
    public function __construct(ScratchProduct $model)
    {
        parent::__construct($model);
    }

    /**
     * @param Request $request
     * @return LengthAwarePaginator
     */
    public function readAll(Request $request): LengthAwarePaginator
    {
        return $this->model->query()->orderByDesc('id')->paginate();
    }

    /**
     * @param $scratchId
     * @return Model|Builder
     */
    public function show($scratchId): Model|Builder
    {
        return $this->model->query()->with(['product', 'package'])->where('id', $scratchId)->firstOrFail();
    }

    /**
     * @param $code
     * @return Model|null
     */
    public function findByCode($code): Model|null
    {
        return $this->model->query()->where('code', $code)->first();
    }

    /**
     * @param $code
     * @return bool
     */
    public function checkScratch($code): bool
    {
        $scratch = $this->findByCode($code);
        if ($scratch != null) {
            if ($scratch->users()->where('is_used_scratches', '=', 1)->count() == 0)
                return true;
            else
                return false;
        }
        return false;
    }

    public function activeProduct($code, $userId)
    {
        $scratch = $this->findByCode($code);
        if ($scratch->package_id != null) {
            $package = $scratch->package()->first();
            $productIds = $package->products()->where('parent_id', '=', null)->get()->pluck('id');
        } else {
            $productIds[] = $scratch->product_id;
        }
        $scratch->users()->attach([$userId], ['is_used_scratches' => 1]);
        $user = $scratch->users()->where('user_id',$userId)->first();
       return $user->userHasProducts()->attach($productIds);
    }

}
