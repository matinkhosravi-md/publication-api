<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 16/10/2021
 * Time: 02:35 PM
 */

namespace App\Repositories\Image;



use Illuminate\Http\Request;

interface ImageRepositoryInterface
{
    /**
     * @param Request $request
     * @return mixed
     */
    public function readAll(Request $request);
}