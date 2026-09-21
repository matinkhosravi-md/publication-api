<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 5/10/2021
 * Time: 3:39 PM
 */

namespace App\Services;


use App\Models\Orientation;
use App\Repositories\Orientation\OrientationRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class OrientationService extends BaseService
{
    /**
     * OtpService constructor.
     *
     * @param OrientationRepositoryInterface $repository
     */
    public function __construct(OrientationRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function deleteByUserId(int $userId): bool
    {
        return $this->repository->deleteByUserId($userId);

    }

    /**
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function readAll()
    {
        return $this->repository->readAll();
    }

    /**
     * @param int $orientationId
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|null|object
     */
    public function show(int $orientationId)
    {
        return $this->repository->show($orientationId);
    }
}
