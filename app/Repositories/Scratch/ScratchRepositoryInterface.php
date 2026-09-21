<?php

namespace App\Repositories\Scratch;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use phpDocumentor\Reflection\Types\Boolean;

interface ScratchRepositoryInterface
{
    public function checkScratch($code):bool;
    public function readAll(Request $request):LengthAwarePaginator;
    public function show($scratchId): Model|Builder;
    public function findByCode($code): Model|null;
}
