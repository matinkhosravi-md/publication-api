<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 24/11/2021
 * Time: 02:42 PM
 */

namespace App\Repositories\Annotation;


use App\Models\Annotation;
use App\Repositories\BaseRepository;

class AnnotationRepository extends BaseRepository implements AnnotationRepositoryInterface
{
    public function __construct(Annotation $model)
    {
        parent::__construct($model);
    }

    public function readByEpisodeId($episodeId,$userId)
    {
       return $this->model->query()
            ->where('episode_id', $episodeId)
            ->where('user_id', $userId)
            ->get();
    }

    public function show($annotationId)
    {
        return $this->model->query()->where('id', $annotationId)->first();
    }
}