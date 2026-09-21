<?php

namespace App\Repositories\Mobile;


use App\Enums\StatusBannerEnum;
use App\Models\Banner;
use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class MobileRepository extends BaseRepository implements MobileRepositoryInterface
{
    /**
     * MobileRepository constructor.
     * @param Banner $model
     */
    public function __construct(Banner $model)
    {
        parent::__construct($model);
    }

    /**
     * @param string $page
     *
     * @param int|null $categoryId
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection|Model|null
     */
    public function findBannerByPage(string $page, int $categoryId = null): Collection
    {
        $result = $this->model->query()->where('page', $page)->where('status', StatusBannerEnum::ACTIVE()->value);
        if ($categoryId != null) {
            $result = $result->where('category_id', $categoryId);
        }
        return $result->orderBy('priority', 'ASC')->get();
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function readAll(Request $request): LengthAwarePaginator
    {
        return $this->model->query()->paginate($request->input('perPage'));
    }

    /**
     * @param int $id
     * @return \Illuminate\Database\Eloquent\Builder|Model|null|object
     */
    public function show(int $id): Model
    {
        return $this->model->query()->where('id', $id)->first();
    }

    /**
     * @param $page
     * @param null $categoryId
     * @return mixed
     */
    public function deleteByPage($page, $categoryId = null)
    {

        $banner = $this->model->query()->where('page', $page);
        if ($page == "category_specific" && $categoryId != null)
            $banner->where('category_id', $categoryId);
        $banner->delete();
    }

    public function showFooter()
    {
        return $this->model->query()->where('setting_key', 'footer')->first();
    }
}
