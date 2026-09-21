<?php

namespace App\Repositories\Episode;


use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface EpisodeRepositoryInterface
{
    /**
     * @param $id
     * @return Collection
     */
    public function readAll($id): Collection;

    /**
     * @param int $id
     * @return Model
     */
    public function show(int $id): Model;


    /**
     * @param $id
     * @return mixed
     */
    public function showFilenameByEpisodeId($id);

    /**
     * @param $courseId
     * @return mixed
     */
    public function getEpisodeOfCourse($courseId);
}
