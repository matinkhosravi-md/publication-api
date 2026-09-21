<?php

namespace App\Traits;

trait MustHaveProfile
{
    /**
     * Determine if the user has a profile.
     *
     * @return bool
     */
    public function hasProfile()
    {
        return (bool)$this->has_profile;
    }

    /**
     * Mark the given user's has_profile as true.
     *
     * @return bool
     */
    public function markProfileAsComplete()
    {
        return $this->forceFill([
            'has_profile' => true,
        ])->save();
    }
}
