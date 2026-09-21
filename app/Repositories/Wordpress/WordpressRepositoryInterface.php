<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 04/01/2022
 * Time: 09:46 AM
 */

namespace App\Repositories\Wordpress;


interface WordpressRepositoryInterface
{
    /**
     * @param array $wordpressId
     * @param string $type
     * @return mixed
     */
    public function findByWordpressId(array $wordpressId, string $type);
}