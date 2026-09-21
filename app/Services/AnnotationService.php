<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 24/11/2021
 * Time: 02:41 PM
 */

namespace App\Services;


use App\Repositories\Annotation\AnnotationRepositoryInterface;

class AnnotationService extends BaseService
{
    /**
     * AddressService constructor.
     * @param AnnotationRepositoryInterface $repository
     */
    public function __construct(AnnotationRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function readByEpisodeId($episodeId,$userId)
    {
        return $this->repository->readByEpisodeId($episodeId,$userId);
    }

    public function show($annotationId)
    {
        return $this->repository->show($annotationId);
    }
}