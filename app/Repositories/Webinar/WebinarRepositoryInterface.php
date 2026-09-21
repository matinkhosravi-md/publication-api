<?php

namespace App\Repositories\Webinar;

use Illuminate\Http\Request;

interface WebinarRepositoryInterface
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
