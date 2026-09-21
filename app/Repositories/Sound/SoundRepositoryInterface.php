<?php

namespace App\Repositories\Sound;


interface SoundRepositoryInterface
{
    public function findEpisodeIdByFilename($filename);

}
