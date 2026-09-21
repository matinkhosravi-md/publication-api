<?php

namespace App\Services\Recommendations;

use App\Models\User;

interface AcquiredProductIdsInterface
{
    /**
     * @param User $user
     * @return array<int, int>
     */
    public function for(User $user): array;
}