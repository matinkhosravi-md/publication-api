<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 04/01/2022
 * Time: 05:26 PM
 */

namespace App\Services;


use App\Repositories\Bank\BankRepositoryInterface;

class BankService extends BaseService
{
    public function __construct(BankRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @return mixed
     */
    public function readAll()
    {
        return $this->repository->readAll();
    }

    /**
     * @param $bankId
     * @return mixed
     */
    public function show($bankId)
    {
        return $this->repository->show($bankId);
    }
}