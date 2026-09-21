<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 01/01/2022
 * Time: 12:51 PM
 */

namespace App\Traits;


use App\Enums\UserTypeEnum;
use App\Services\PublisherService;
use App\Services\UserService;

trait UserPublisherCreation
{
    public function registerAndUpdateUserSide($inputs)
    {
        $attribute["phone"] = $inputs["phone"];
        $attribute["country_code_id"] = 1;
        $user = $this->registerUser($attribute)["user"];
        $inputs["role"] = UserTypeEnum::PUBLISHER()->value;
        return $this->update($user->id, $inputs);
    }

    public function registerUser($attribute)
    {
        $userService = app()->make(UserService::class);
        return $userService->registerByPhoneNumber($attribute);
    }

    public function update($userId, $inputs)
    {
        $userService = app()->make(UserService::class);
        return $userService->updateAndFetch($userId, $inputs);
    }

    public function storePublisher($inputs)
    {
        $publisherService = app()->make(PublisherService::class);
        return $publisherService->create($inputs);
    }
}