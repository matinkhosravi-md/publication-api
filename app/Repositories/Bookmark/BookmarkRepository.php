<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 10:11 AM
 */

namespace App\Repositories\Bookmark;


use App\Enums\ProductTypeEnum;
use App\Models\Bookmark;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class BookmarkRepository extends BaseRepository implements BookmarkRepositoryInterface
{
    /**
     * BookmarkRepository constructor.
     *
     * @param Bookmark $model
     */
    public function __construct(Bookmark $model)
    {
        parent::__construct($model);
    }

    /**
     * @param string $type
     * @param int $userId
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function show(string $type, int $userId): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        if ($type == 'package') {
            return $this->model->with(['package.images'])->where('type', $type)->where('user_id', $userId)->orderByDesc('id')->paginate(5);
        } else {
            return $this->model->with(['product.images'])->where('type', $type)->where('user_id', $userId)->orderByDesc('id')->paginate(5);
        }
    }

    /**
     * @param $input
     * @return int|mixed
     */
    public function thereIsBookmarkForThisUserAndProductBefore($input)
    {
        $bookmark = $this->model->query()->where('user_id', $input['user_id']);
        if (isset($input["product_id"])) {
            $bookmark = $bookmark->where('product_id', $input["product_id"]);
        } elseif (isset($input['package_id'])) {
            $bookmark = $bookmark->where('package_id', $input["package_id"]);
        }
        return $bookmark->count();
    }

    /**
     * @param $input
     * @return mixed
     */
    public function deleteByProductId($input)
    {
        $bookmark = $this->model->query()->where('user_id', request()->user()->id);
        if (isset($input["product_id"]))
            $bookmark = $bookmark->where('product_id', $input["product_id"]);
        elseif (isset($input["package_id"]))
            $bookmark = $bookmark->where('package_id', $input["package_id"]);
        return $bookmark->delete();
    }

    public function countBookmarkByTypeOfUser($userId, $type)
    {
        return $this->model->query()->where('user_id', $userId)->where('type', $type)->count();
    }

    public function getDashboardInformation(Request $request)
    {
        $bookmark = $this->model->query();
        if ($request->has('publisher_id'))
            $bookmark = $bookmark->whereHas('product', function ($query) use ($request) {
                $query->where('publisher_id', $request->input('publisher_id'));
            });
        return $bookmark->count();
    }
}
