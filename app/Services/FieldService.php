<?php


namespace App\Services;


use App\Models\Field;
use App\Repositories\Field\FieldRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class FieldService extends BaseService
{
    /**
     * fieldService constructor.
     *
     * @param FieldRepositoryInterface $repository
     */

    public function __construct(FieldRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param Request $request
     * @return Collection
     */
    public function read(Request $request)
    {
        return $this->repository->readAll();
    }

    /**
     * @param int $fieldId
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|null|object
     */
    public function readSingle(int $fieldId): ?Model
    {
        return $this->repository->readSingle($fieldId);
    }

    /**
     * @return Field[]|\Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        return $this->repository->getAll();
    }

    /**
     * @param $id
     * @param array $inputs
     * @return mixed
     */
    public function fieldOrientation($id, array $inputs)
    {
        return $this->repository->fieldOrientation($id, $inputs);
    }

    /**
     * @param $id
     * @param array $inputs
     * @return mixed
     */
    public function fieldCategory($id, array $inputs)
    {
        return $this->repository->fieldCategory($id, $inputs);
    }

    public function findRelatedCategory($id){
        return $this->repository->findRelatedCategory($id);
    }

}
