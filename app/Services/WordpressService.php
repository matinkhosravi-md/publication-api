<?php

namespace App\Services;


use App\Repositories\Wordpress\WordpressRepositoryInterface;

class WordpressService extends BaseService
{
    /**
     * WordpressService constructor.
     * @param WordpressRepositoryInterface $repository
     */
    public function __construct(WordpressRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param array $wordpressId
     * @param string $type
     * @return mixed
     */
    public function findByWordpressId(array $wordpressId,string $type)
    {
       return $this->repository->findByWordpressId($wordpressId,$type);
    }
}