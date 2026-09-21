<?php

namespace App\Http\Controllers\api\v1;

use App\Enums\UserTypeEnum;
use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Http\Request;

class PanelAuthController extends Controller
{
    public function login(Request $request, UserService $userService)
    {
        $inputs = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);
        $credentials = $userService->getCredentials($inputs);
        $guard = auth('api');

        // Never attempt a password-only lookup for an unsupported username format.
        if ((!isset($credentials['email']) && !isset($credentials['phone'])) ||
            !$guard->validate($credentials)) {
            return failed('نام کاربری یا گذرواژه شما غلط می باشد.', 401);
        }

        $user = $guard->getLastAttempted();
        if (!in_array($user->role, [UserTypeEnum::ADMIN()->value, UserTypeEnum::PUBLISHER()->value], true)) {
            return failed('شما مجوز ورود به این پنل را ندارید.', 403);
        }

        return success('کاربر با موفقیت وارد شد.', [
            'access_token' => $guard->login($user),
            'token_type' => 'Bearer',
            'token_expires_in' => env('JWT_TTL'),
            'user' => $user,
        ], 200);
    }
}
