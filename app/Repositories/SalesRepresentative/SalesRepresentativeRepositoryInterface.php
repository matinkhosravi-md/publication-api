<?php

namespace App\Repositories\SalesRepresentative;

use Illuminate\Http\Request;

interface SalesRepresentativeRepositoryInterface
{
    /**
     * @param Request $request
     * @return mixed
     */
    public function readAll(Request $request);

    /**
     * @param int $id
     * @return mixed
     */
    public function show(int $id);
}
