<?php

namespace App\Repositories\Advertisement;

use Illuminate\Database\Eloquent\Model;

interface AdvertisementRepositoryInterface
{
    /**
     * @param array $attributes
     * @param array $relation
     * @param array $product_ids
     * @return Model
     */
    public function createWithRelations(array $attributes, array $relation, array $product_ids): Model;

    /**
     * @param $advertisementId
     * @param $userId
     * @return mixed
     */
    public function show($advertisementId, $userId);

    /**
     * @param $advertisementId
     * @param $attributes
     * @return mixed
     */
    public function updateWithRelation($advertisementId, $attributes);



}
