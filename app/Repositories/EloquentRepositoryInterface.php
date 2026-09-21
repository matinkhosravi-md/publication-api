<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Client\Request;
use Illuminate\Pagination\LengthAwarePaginator;

interface EloquentRepositoryInterface
{
    /**
     * @param array $attributes
     *
     * @return Model
     */
    public function create(array $attributes): Model;

    /**
     * @param int $modelId
     * @param array $attributes
     *
     * @return bool
     */
    public function update(int $modelId, array $attributes): bool;

    /**
     * @param int $id
     * @return Model
     * @throws ModelNotFoundException
     */
    public function find(int $id): ?Model;


    /**
     * @param int $id
     * @return mixed
     */
    public function delete(int $id);

    /**
     * @param Request $request
     * @param $perPage
     * @return mixed
     */
    public function read(Request $request, $perPage);

    /**
     * @param int $id
     * @param array $attributes
     * @return Model|null
     */
    public function updateAndFetch(int $id, array $attributes): ?Model;

    public function search(string $key, string $type): array;



}
