<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 16/10/2021
 * Time: 02:33 PM
 */

namespace App\Services;


use App\Repositories\Image\ImageRepositoryInterface;
use Illuminate\Http\Request;

class ImageService extends BaseService
{
    public function __construct(ImageRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function readAll(Request $request)
    {
        return $this->repository->readAll($request);
    }
    public function show($id)
    {
        return $this->repository->show($id);
    }
}