<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 04/01/2022
 * Time: 05:08 PM
 */

namespace App\Services;


use App\Repositories\Account\AccountRepositoryInterface;

class AccountService extends BaseService
{
    public function __construct(AccountRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function show($accountId)
    {
        return $this->repository->show($accountId);
    }


    public function active($userId)
    {
        return $this->repository->active($userId);
    }
}