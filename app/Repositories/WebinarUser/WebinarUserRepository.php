<?php

namespace App\Repositories\WebinarUser;

use App\Models\WebinarUser;
use App\Repositories\BaseRepository;

class WebinarUserRepository extends BaseRepository implements WebinarUserRepositoryInterface
{

    public function __construct(WebinarUser $model)
    {
        parent::__construct($model);
    }

    public function userHasWebinar($email)
    {
        return $this->model->query()->where('email', $email)->with('webinar')->orderByDesc('id')->get()->map(function ($item){
            return $item->webinar;
        });
    }
}
