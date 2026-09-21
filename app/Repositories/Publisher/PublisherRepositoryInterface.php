<?php

namespace App\Repositories\Publisher;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface PublisherRepositoryInterface
{
    /**
     * @param Request $request
     * @return mixed
     */
    public function readAll(Request $request,$type);

    /**
     * @param array $inputs
     * @param array $categoriesId
     * @param int|null $limit
     * @return mixed
     */
    public function show(array $inputs, array $categoriesId,int $limit=null);

    /**
     * @param int $id
     * @return Collection
     */
    public function showFieldOfPublisher(int $id): Collection;

    /**
     * @param int $id
     * @return mixed
     */
    public function showById(int $id);

    /**
     * @param $publisherId
     * @return mixed
     */
    public function makePublisherVip($publisherId);

    /**
     * @param $publisherId
     * @return mixed
     */
    public function disablePublisherVip($publisherId);


    /**
     * @param $publisherId
     * @return mixed
     */
    public function saleReport($publisherId);

    /**
     * @param $imageIds
     * @param $publisherId
     * @return mixed
     */
    public function syncImage($imageIds, $publisherId);



}
