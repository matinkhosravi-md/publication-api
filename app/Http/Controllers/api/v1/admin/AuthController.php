<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\Auth\LoginRequest;
use App\Http\Requests\admin\Auth\RegisterRequest;
use App\Services\OtpService;
use App\Services\UserService;
use App\Traits\UserPublisherCreation;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    protected $otpService;
    protected $userService;

    public function __construct(UserService $userService, OtpService $otpService)
    {
        $this->otpService = $otpService;
        $this->userService = $userService;
    }

    public function register(RegisterRequest $request)
    {
        $inputs = $request->only([
            'phone',
        ]);

        $inputs["country_code_id"] = 1;
        $user = $this->userService->registerByPhoneNumber($inputs)["user"];
        $inputs["password"] = bcrypt($request->input('password'));
        $updateUser = $this->userService->updateAndFetch($user->id, $inputs);
        if ($updateUser) {
            $accessToken = JWTAuth::fromUser($user);
            return success('کاربر با موفقیت ثبت شد.', [
                'otp_length' => (int)env('OTP_LENGTH'),
                'otp_expires_in' => (int)env('OTP_EXPIRES_IN'),
                'access_token' => $accessToken,
                'token_type' => 'Bearer',
                'token_expires_in' => env('JWT_TTL'),
            ], 200);
        }
        return failed('خطایی رخ داده است.', 500);
    }


    public function login(LoginRequest $request)
    {
        $inputs = $request->only([
            'username',
            'password',
        ]);
        $credentials = $this->userService->getCredentials($inputs);
        if (!$accessToken = auth('api')->attempt($credentials)) {
            return failed('نام کاربری یا گذرواژه شما غلط می باشد.', 401);
        }
        return success('کاربر با موفقیت وارد شد.', [
            'access_token' => $accessToken,
            'token_type' => 'Bearer',
            'token_expires_in' => env('JWT_TTL'),
            'user' => JWTAuth::setToken($accessToken)->toUser(),

        ], 200);

    }
}
