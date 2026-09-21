<?php

namespace App\Services;

use App\Models\Otp;
use App\Repositories\Otp\OtpRepositoryInterface;
use Carbon\Carbon;

class OtpService extends BaseService
{

    /**
     * OtpService constructor.
     * @param OtpRepositoryInterface $repository
     */
    public function __construct(OtpRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param int $userId
     * @return bool
     */
    public function deleteAllUserOtps(int $userId): bool
    {
        return $this->repository->deleteAll($userId);
    }

    /**
     * @param int $userId
     * @param int $code
     * @param string $expiresAt
     *
     * @return bool
     */
    public function deleteOtp(int $userId, int $code, string $expiresAt): bool
    {
        return $this->repository->deleteOtp($userId, $code, $expiresAt);
    }
}
