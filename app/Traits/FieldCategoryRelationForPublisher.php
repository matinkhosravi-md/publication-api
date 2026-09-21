<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/27/2021
 * Time: 1:27 PM
 */

namespace App\Traits;


use App\Services\FieldService;
use Illuminate\Contracts\Container\BindingResolutionException;

trait FieldCategoryRelationForPublisher
{
    /**
     * @param $field_id
     * @return mixed
     * @throws BindingResolutionException
     */
    public function findCategoryRelatedToField($field_id)
    {
        $fieldService = app()->make(FieldService::class);
        return $fieldService->findRelatedCategory($field_id);
    }

}
