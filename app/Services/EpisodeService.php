<?php

namespace App\Services;


use App\Repositories\Episode\EpisodeRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class EpisodeService extends BaseService
{

    /**
     * EpisodeService constructor.
     * @param EpisodeRepositoryInterface $repository
     */
    public function __construct(EpisodeRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param $id
     * @return Collection
     */
    public function readAll($id)
    {
        return $this->repository->readAll($id);
    }

    /**
     * @param int $id
     * @return Model|null
     */
    public function show(int $id): ?Model
    {
        return $this->repository->show($id);
    }

    /**
     * @param $episodeId
     * @return mixed
     */
    public function userHasBuyByEpisodeId($episodeId)
    {
        return $this->repository->userHasBuyProductByEpisodeId($episodeId);
    }

    /**
     * @param $id
     * @return mixed
     */
    public function showFilenameByEpisodeId($id)
    {
        return $this->repository->showFilenameByEpisodeId($id);
    }

    /**
     * @param $episodeId
     * @param $type
     * @return mixed
     */
    public function deleteRelationOfEpisode($episodeId, $type)
    {
        return $this->repository->deleteRelationOfEpisode($episodeId,$type);
    }

    /**
     * @param $courseId
     * @return mixed
     */
    public function getEpisodeOfCourse($courseId)
    {
        return $this->repository->getEpisodeOfCourse($courseId);
    }

}
