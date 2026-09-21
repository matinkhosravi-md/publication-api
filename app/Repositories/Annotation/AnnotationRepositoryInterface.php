<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 24/11/2021
 * Time: 02:43 PM
 */

namespace App\Repositories\Annotation;


interface AnnotationRepositoryInterface
{
    public function readByEpisodeId($episodeId,$userId);
    public function show($annotationId);


}