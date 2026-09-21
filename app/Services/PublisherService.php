<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 5/15/2021
 * Time: 10:45 AM
 */

namespace App\Services;


use App\Models\Publisher;
use App\Repositories\Publisher\PublisherRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use phpDocumentor\Reflection\Types\Boolean;

class PublisherService extends BaseService
{
    /**
     * CreatorService constructor.
     *
     * @param PublisherRepositoryInterface $repository
     */
    public function __construct(PublisherRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param Request $request
     * @param $type
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function readAll(Request $request, $type)
    {
        return $this->repository->readAll($request, $type);
    }

    /**
     * @param array $id
     * @param array $categoriesId
     * @param int|null $limit
     * @return mixed
     */
    public function show(array $id, array $categoriesId,int $limit=null)
    {
        $publishers = $this->repository->show($id, $categoriesId,$limit);
        $publishers->fields->push(config('constants.field'));
        return $publishers;
    }

    /**
     * @param int $id
     * @return mixed
     */
    public function showById(int $id)
    {
        return $this->repository->showById($id);
    }

    /**
     * @param $id
     * @return Model
     */
    public function showFieldOfPublisher($id)
    {
        $publishers=$this->repository->showFieldOfPublisher($id);
        $publishers->push(config('constants.field'));
        return $publishers;
    }

    /**
     * @param string $key
     * @param string $type
     * @return mixed
     */
    public function search(string $key, string $type)
    {
        return $this->repository->search($key, $type);
    }

    /**
     * @param $publisherId
     * @return mixed
     */
    public function makePublisherVip($publisherId)
    {
        return $this->repository->makePublisherVip($publisherId);
    }

    /**
     * @param $publisherId
     * @return mixed
     */
    public function disablePublisherVip($publisherId)
    {
        return $this->repository->disablePublisherVip($publisherId);
    }

    /**
     * @param $publisherId
     * @return mixed
     */
    public function saleReport($publisherId)
    {
        return $this->repository->saleReport($publisherId);
    }

    public function syncImage($imageIds, $publisherId)
    {
        return $this->repository->syncImage($imageIds, $publisherId);
    }
}
