<?php

namespace App\Services;


use App\Models\Address;
use App\Repositories\Address\AddressRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class AddressService extends BaseService
{
    /**
     * AddressService constructor.
     * @param AddressRepositoryInterface $repository
     */
    public function __construct(AddressRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param int $id
     * @param $userId
     * @return Model|null
     */
    public function show(int $id, $userId): ?Model
    {
        return $this->repository->show($id, $userId);
    }

    /**
     * @param int $id
     * @return bool
     */
    public function addressBecomePriority(int $id)
    {
        $attribute['priority'] = true;
        return $this->repository->addressBecomePriority($id, $attribute);
    }

    /**
     * @param $userId
     * @return mixed
     */
    public function countAddress($userId)
    {
        return $this->repository->countAddressByUserId($userId);
    }

    public function readByUserId($userId)
    {
        return $this->repository->readByUserId($userId);
    }

    /**
     * @param $id
     * @return mixed
     */
    public function showById($id)
    {
        return $this->repository->showById($id);
    }

}
