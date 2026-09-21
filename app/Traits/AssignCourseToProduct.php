<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 6/6/2021
 * Time: 6:07 PM
 */

namespace App\Traits;



use App\Services\CourseService;
use App\Services\ProductService;
use \App\Repositories\Product\ProductRepositoryInterface;
use \App\Repositories\Course\CourseRepositoryInterface;

trait AssignCourseToProduct
{
    public function assignCourseToProduct(int $course_id,int $product_id)
    {
        $course = app()->make(CourseRepositoryInterface::class)->show($course_id);
	$product = app()->make(ProductRepositoryInterface::class)->show($product_id);
	$product->courses()->attach($course);
    }

}
