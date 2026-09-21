<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ResendRequest;
use App\Http\Requests\Auth\VerifyRequest;
use App\Notifications\verifyPhone;
use App\Services\CountryCodeService;
use App\Services\OtpService;
use App\Services\UserService;
use App\Traits\DeviceCheckForUser;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notifiable;
use phpDocumentor\Reflection\Types\Boolean;
use phpDocumentor\Reflection\Types\False_;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    use Notifiable, DeviceCheckForUser;

    private UserService $userService;

    /**
     * @var OtpService
     */
    private OtpService $otpService;

    private CountryCodeService $countryCodeService;

    /**
     * AuthController constructor.
     *
     * @param UserService $userService
     * @param OtpService $otpService
     * @param countryCodeService $countryCodeService
     */

    public function __construct(UserService $userService, OtpService $otpService, CountryCodeService $countryCodeService)
    {
        $this->userService = $userService;
        $this->otpService = $otpService;
        $this->countryCodeService = $countryCodeService;
    }

    /**
     * @param RegisterRequest $request
     * @return JsonResponse
     */
    public function register(RegisterRequest $request) : JsonResponse
    {
        $inputs['phone'] = '0' . $request->input('phone');
        $inputs['country_code_id'] = $this->countryCodeService->getIdCountryCode($request->input('country_code'));
        $result = $this->userService->registerByPhoneNumber($inputs);
        $user = $result['user'];
        if (!is_null($user)) {
            $accessToken = JWTAuth::fromUser($user);
            return success('کاربر با موفقیت ثبت شد.', [
                'otp_length' => (int)env('OTP_LENGTH'),
                'otp_expires_in' => (int)env('OTP_EXPIRES_IN'),
                'access_token' => $accessToken,
                'token_type' => 'Bearer',
                'token_expires_in' => env('JWT_TTL'),
                'role' => $user->role
            ], 200);
        }
        return failed('خطایی رخ داده است.', 500);
    }

    /**
     * @param VerifyRequest $request
     *
     * @return JsonResponse | boolean
     */
    public function verify(VerifyRequest $request): JsonResponse|bool
    {
        $userId = $request->user()->id;
        $otp = $request->input('otp');
        $inputs = $request->except('otp');
        $inputs['user_id'] = $userId;

        $contact = $this->userService->getContactForVerification($userId);

        // ✅ شماره‌های تست
        $testNumbers = ['09121111111', '09350000000','09128393497','09195318368']; // اینجا شماره‌های تست رو بذار

        // اگر شماره تستی بود و otp برابر 0000
        if (in_array($contact, $testNumbers) && $otp === '0000') {
            $this->userService->markPhoneNumberAsUnverified($userId);
            if ($this->userService->markContactAsVerified($userId)) {
                return success('شماره تماس ' . $contact . ' با موفقیت تایید شد.', auth()->user());
            }
            return failed('شماره تماس ' . $contact . ' تایید نشد.', 500);
        }

        // روال عادی OTP
        if ($this->otpService->deleteOtp($userId, $otp, Carbon::now()->subSeconds(1200))) {
            if ($this->checkDevice($inputs) === true) {
                $this->userService->markPhoneNumberAsUnverified($userId);
                if ($this->userService->markContactAsVerified($userId)) {
                    return success('شماره تماس ' . $contact . ' با موفقیت تایید شد.', auth()->user());
                }
                return failed('شماره تماس ' . $contact . ' تایید نشد.', 500);
            } elseif ($this->checkDevice($inputs) === false) {
                return failed('کاربر گرامی تعداد دیوایس های شما از حد مجاز بیشتر است', 450);
            }
        }

        return failed('شماره تماس ' . $contact . ' تایید نشد.', 422);
    }


    /**
     * @param ResendRequest $request
     *
     * @return JsonResponse
     */
    public function resend(ResendRequest $request) : JsonResponse
    {
        $user = auth()->user();

        $this->notify(new VerifyPhone($user, 'verify'));

        return success('کد تایید مجدد ارسال شد.', [
            'otp_length' => (int)env('OTP_LENGTH'),
            'otp_expires_in' => (int)env('OTP_EXPIRES_IN'),
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function refresh(Request $request) : JsonResponse
    {
        $phone = '0' . $request->input('phone');
        $user = $this->userService->getUserByPhone($phone);
        $access_token = JWTAuth::fromUser($user);
        $result = [
            'access_token' => $access_token,
            'token_type' => 'Bearer',
            'token_expires_in' => (int)env('JWT_TTL') * 60
        ];

        return success('Token successfully refreshed.', $result);
    }

    /**
     * @return JsonResponse
     */
    public function logout() : JsonResponse
    {
        $this->makeDeviceDisable(auth()->user()->id);
        auth()->logout();
        return success('کاربر با موفقیت خارج شد.');

    }
}
