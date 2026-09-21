<?php

namespace App\Http\Controllers\api\v1\admin;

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

    public function import(Request $request)
    {
        $file = $request->file('file');
        $users = $this->webinarUsersService->import($file);
        return success('users imported', $users);
    }


}
