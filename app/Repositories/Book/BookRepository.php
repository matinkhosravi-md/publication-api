<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 9/11/2021
 * Time: 7:16 PM
 */

namespace App\Repositories\Book;


use App\Models\Book;
use App\Repositories\BaseRepository;

class BookRepository extends BaseRepository implements BookRepositoryInterface
{
    /**
     * BasketService constructor.
     * @param Book $model
     */
    public function __construct(Book $model)
    {
        parent::__construct($model);
    }

}
