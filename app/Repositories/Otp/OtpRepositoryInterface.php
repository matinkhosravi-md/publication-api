<?php

namespace App\Repositories\Otp;

interface OtpRepositoryInterface
{
    /**
     * @param int $userId *
     * @return mixed
     */
    public function deleteAll(int $userId): bool;

    /**
     * @param int $userId
     * @param int $code
     * @param string $expiresAt
     *
     * @return bool
     */
    public function deleteOtp(int $userId, int $code, string $expiresAt): bool;

}
