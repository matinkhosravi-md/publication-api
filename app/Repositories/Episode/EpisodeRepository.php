<?php

namespace App\Repositories\Episode;


use App\Models\Episode;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class EpisodeRepository extends BaseRepository implements EpisodeRepositoryInterface
{
    /**
     * EpisodeRepository constructor.
     * @param Episode $model
     */
    public function __construct(Episode $model)
    {
        parent::__construct($model);
    }

    /**
     * @param $id
     * @return Collection
     */
    public function readAll($id): Collection
    {
        return $this->model->query()->where('course_id', $id)->orderBy('episode_number')->get();
    }

    /**
     * @param int $id
     * @return Model|null
     */
    public function show(int $id): Model
    {
        return $this->model->query()->where('id', $id)->first();
    }


    public function userHasBuyProductByEpisodeId($episodeId)
    {
        $episode = $this->find($episodeId);
        $course = $episode->course()->first();
        return $course->products()->get()->pluck('id');
    }

    /**
     * @param $id
     * @return mixed
     */
    public function showFilenameByEpisodeId($id)
    {
        $episode = $this->find($id);
        if ($episode->type == 'video')
            return $episode->video()->first();
        if ($episode->type == 'book' || $episode->type == 'article')
            return $episode->book()->first();
        if ($episode->type == 'sound')
            return $episode->sound()->first();
    }

    public function deleteRelationOfEpisode($episodeId, $type)
    {
        $episode = $this->find($episodeId);
        return $episode->$type()->delete();
    }

    /**
     * @param $courseId
     * @return mixed
     */
    public function getEpisodeOfCourse($courseId)
    {
        return $this->model->query()->where('course_id', $courseId)->first();
    }
}
