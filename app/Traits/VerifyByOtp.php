<?php

namespace App\Traits;

use App\Repositories\Otp\OtpRepositoryInterface;
use App\Services\OtpService;

trait VerifyByOtp
{
    /**
     * Generate new OTP (deletes previous ones)
     *
     * @param mixed $user
     * @return string
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public static function deleteAndGenerateOtp($user)
    {

        $otpService = app()->make(OtpService::class);

        $otp = generate_otp(4);

        $otpService->deleteAllUserOtps($user->id);
        $input["user_id"]=$user->id;
        $input["code"]=$otp;
        $otpService->create($input);

        return $otp;
    }
}
