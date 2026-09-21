<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 11:13 AM
 */

namespace App\Repositories\Field;


use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface FieldRepositoryInterface
{
    public function readAll(): Collection;

    public function readSingle(int $fieldId): Model;

    public function getAll(): Collection;

    public function fieldOrientation($id, array $inputs);

    public function fieldCategory($id, array $inputs);

    public function findRelatedCategory($id);

}
