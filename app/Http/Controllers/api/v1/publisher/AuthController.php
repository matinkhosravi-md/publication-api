<?php

namespace App\Http\Controllers\api\v1\publisher;

use App\Http\Controllers\Controller;
use App\Http\Requests\publisher\CompletePublisherRequest;
use App\Http\Requests\publisher\LoginRequest;
use App\Http\Requests\publisher\RegisterRequest;
use App\Http\Requests\publisher\VerifyRequest;
use App\Models\User;
use App\Services\OtpService;
use App\Services\PublisherService;
use App\Services\UserService;
use App\Traits\UserPublisherCreation;
use Carbon\Carbon;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    use UserPublisherCreation;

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
            'email',
        ]);
        $inputs["password"] = bcrypt($request->input('password'));
        $user = $this->registerAndUpdateUserSide($inputs);
        if (!is_null($user)) {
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
            'otp_length' => (int)env('OTP_LENGTH'),
            'otp_expires_in' => (int)env('OTP_EXPIRES_IN'),
            'access_token' => $accessToken,
            'token_type' => 'Bearer',
            'token_expires_in' => env('JWT_TTL'),
            'user' => JWTAuth::setToken($accessToken)->toUser(),
        ], 200);

    }


    public function verify(VerifyRequest $request)
    {
        if ($this->otpService->deleteOtp($request->user()->id, $request->input('otp'), Carbon::now()->subSeconds(1200))) {
            $this->userService->markPhoneNumberAsUnverified($request->user()->id);
            if ($this->userService->markContactAsVerified($request->user()->id)) {
                return success('شماره تماس' . ' ' . $this->userService->getContactForVerification($request->user()->id) . ' با موفقیت تایید شد.', auth()->user());
            }
            return failed('contact is not' . ' ' . $this->userService->getContactForVerification($request->user()->id), 500);

        }
        return failed('شماره تماس' . ' ' . $this->userService->getContactForVerification($request->user()->id) . 'تایید نشد.', 422);
    }

    /**
     * @param CompletePublisherRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function completePublisher(CompletePublisherRequest $request)
    {
        $inputs = $request->except(['file']);
        $inputs["user_id"] = $request->user()->id;
        $inputs["file_upload"] = uploadFileBase64();
        $inputs["meta_name"] = "#_{$request->input('name')}";
        return success('Publisher Created Successfully', $this->storePublisher($inputs));
    }
}
