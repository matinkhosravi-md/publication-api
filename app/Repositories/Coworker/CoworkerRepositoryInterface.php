<?php

namespace App\Repositories\Coworker;

use Illuminate\Http\Request;

Interface CoworkerRepositoryInterface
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
