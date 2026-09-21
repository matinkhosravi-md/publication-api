<?php

namespace App\Traits;

use App\Enums\OtpTypeEnum;
use App\Models\User;
use App\Notifications\VerifyEmail;
use App\Notifications\VerifyPhoneNumber;

trait MustVerifyContact
{
    /**
     * Determine if the user has verified their contact.
     *
     * @param string|null $type
     *
     * @return bool
     */
    public function __construct()
    {

    }

    public function hasVerifiedContact(string $type = null)
    {
        if (!is_null($type)) {
            return $type === OtpTypeEnum::EMAIL()->value && $this->hasVerifiedEmail()
                || $type === OtpTypeEnum::PHONE_NUMBER()->value && $this->hasVerifiedPhoneNumber();
        }

        return $this->hasVerifiedEmail() || $this->hasVerifiedPhoneNumber();
    }

    /**
     * Determine if the user has verified their email address.
     *
     * @return bool
     */
    public function hasVerifiedEmail()
    {
        return !is_null($this->email_verified_at);
    }

    /**
     * Determine if the user has verified their phone number.
     *
     * @return bool
     */
    public function hasVerifiedPhoneNumber()
    {
        return !is_null($this->phone_number_verified_at);
    }

    /**
     * Mark the given user's contact as verified.
     *
     * @param string $type
     *
     * @return bool
     */
    public function markContactAsVerified(string $type)
    {
        if ($type === OtpTypeEnum::EMAIL()->value && !$this->hasVerifiedEmail()) {
            return $this->markEmailAsVerified();
        }

        if ($type === OtpTypeEnum::PHONE_NUMBER()->value && !$this->hasVerifiedPhoneNumber()) {
            return $this->markPhoneNumberAsVerified();
        }

        return false;
    }

    /**
     * Mark the given user's email as verified.
     *
     * @return bool
     */
    public function markEmailAsVerified()
    {
        return $this->forceFill([
            'email_verified_at' => $this->freshTimestamp(),
        ])->save();
    }

    /**
     * Mark the given user's phone number as verified.
     *
     * @return bool
     */
    public function markPhoneNumberAsVerified()
    {
        return $this->forceFill([
            'phone_number_verified_at' => $this->freshTimestamp(),
        ])->save();
    }

    /**
     * Mark the given user's email as unverified.
     *
     * @return bool
     */
    public function markEmailAsUnverified()
    {
        return $this->forceFill([
            'email_verified_at' => null,
        ])->save();
    }

    /**
     * Mark the given user's phone number as unverified.
     *
     * @return bool
     */
    public function markPhoneNumberAsUnverified()
    {
        return $this->forceFill([
            'phone_number_verified_at' => null,
        ])->save();
    }

    /**
     * Send the email verification notification.
     *
     * @param OtpTypeEnum|string $type
     * @param object $user
     * @return string
     */
    public function sendVerificationNotification($user,$type)
    {

        if ($type == OtpTypeEnum::EMAIL() || $type === OtpTypeEnum::EMAIL()->value) {
            $this->notify(new VerifyEmail());
        }
        if ($type == OtpTypeEnum::PHONE_NUMBER() || $type === OtpTypeEnum::PHONE_NUMBER()->value) {

            $this->notify(new VerifyPhoneNumber($user));
        }
    }

    /**
     * Get the contact that should be used for verification.
     *
     * @param string $type
     *
     * @return string|null
     */
    public function getContactForVerification(string $type)
    {
        if ($type === OtpTypeEnum::EMAIL()->value) {
            return $this->getEmailForVerification();
        }

        if ($type === OtpTypeEnum::PHONE_NUMBER()->value) {
            return $this->getPhoneNumberForVerification();
        }

        return null;
    }

    /**
     * Get the email address that should be used for verification.
     *
     * @return string
     */
    public function getEmailForVerification()
    {
        return $this->email;
    }

    /**
     * Get the phone number that should be used for verification.
     *
     * @return string
     */
    public function getPhoneNumberForVerification()
    {
        return $this->phone_number;
    }
}
