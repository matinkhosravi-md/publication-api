<?php


namespace App\Traits;


use App\Services\CourseService;
use App\Services\EpisodeService;

trait getProductSample
{
    public function getProductCourse($productId)
    {
        $courseService = app()->make(CourseService::class);
        return $courseService->getCourseOfProduct($productId);
    }

    public function getCourseEpisode($courseId)
    {
        $episodeService = app()->make(EpisodeService::class);
        return $episodeService->getEpisodeOfCourse($courseId);
    }
}
