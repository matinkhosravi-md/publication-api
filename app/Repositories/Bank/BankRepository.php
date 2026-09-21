<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 04/01/2022
 * Time: 05:24 PM
 */

namespace App\Repositories\Bank;


use App\Models\Bank;

use App\Repositories\BaseRepository;

class BankRepository extends BaseRepository implements BankRepositoryInterface
{
    public function __construct(Bank $model)
    {
        parent::__construct($model);
    }

    public function readAll()
    {
        return $this->model->query()->get();
    }

    /**
     * @param $bankId
     * @return mixed
     */
    public function show($bankId)
    {
        return $this->model->query()->where('id',$bankId)->first();
    }

}
