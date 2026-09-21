<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 08/11/2021
 * Time: 03:06 PM
 */

namespace App\Traits;
use \App\Repositories\Image\ImageRepositoryInterface;

use App\Services\ImageService;

trait StoreImage
{
    public function StoreUploadedImageInDataBase($images)
    {
       return app()->make(ImageRepositoryInterface::class)->create($images);
    }

}
