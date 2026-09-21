<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\WebinarUser\ShowWebinarUserRequest;
use App\Services\WebinarUsersService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebinarUserController extends Controller
{

    protected WebinarUsersService $webinarUsersService;

    public function __construct(WebinarUsersService $webinarUsersService)
    {
        $this->webinarUsersService = $webinarUsersService;
    }

    public function userHasWebinar(ShowWebinarUserRequest $request): JsonResponse
    {
        $email = $request->input('email');
        $user = $this->webinarUsersService->userHasWebinar($email);
        if ($user)
            return success('user has this webinar', $user);
        return failed("user has not this webinar", 403);
    }
}
