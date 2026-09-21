<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 11:47 AM
 */

namespace App\Repositories\Orientation;


use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface OrientationRepositoryInterface
{
    /**
     * @param int $userId
     * @return bool
     */
    public function deleteByUserId(int $userId): bool;

    /**
     * @return Collection
     */
    public function readAll(): Collection;

    /**
     * @param int $orientationId
     * @return Model
     */
    public function show(int $orientationId): Model;
}
