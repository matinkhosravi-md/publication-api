<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 04/01/2022
 * Time: 05:09 PM
 */

namespace App\Repositories\Account;


use App\Models\BankAccount;
use App\Repositories\BaseRepository;

class AccountRepository extends BaseRepository implements AccountRepositoryInterface
{
    public function __construct(BankAccount $model)
    {
        parent::__construct($model);
    }

    /**
     * @param $accountId
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|object|null
     */
    public function show($accountId)
    {
        return $this->model->query()->where('id', $accountId)->with(['bank', 'user'])->first();
    }

    public function active($userId)
    {
        return $this->model->query()->with('bank')->scopes('active')->where('user_id',$userId)->first();
    }
}