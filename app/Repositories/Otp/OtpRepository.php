<?php

namespace App\Repositories\Otp;

use App\Models\Otp;
use App\Repositories\BaseRepository;
use Carbon\Carbon;

class OtpRepository extends BaseRepository implements OtpRepositoryInterface
{
    /**
     * OtpRepository constructor.
     *
     * @param Otp $model
     */
    public function __construct(Otp $model)
    {
        parent::__construct($model);
    }

    /**
     * @inheritDoc
     */
    public function deleteAll(int $userId): bool
    {
        return $this->model
            ->query()
            ->where('user_id', $userId)
            ->delete();
    }

    /**
     * @inheritDoc
     */
    public function deleteOtp(int $userId, int $code, string $expiresAt): bool
    {
        return $this->model
            ->query()
            ->where('user_id', $userId)
            ->where('code', $code)
            ->where('created_at', '>', $expiresAt)
            ->delete();
    }
}
