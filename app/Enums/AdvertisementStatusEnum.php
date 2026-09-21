<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;

/**
 * @method static self PENDING()
 * @method static self APPROVED()
 * @method static self REJECTED()
 * @method static self EXPIRED()
 * @method static self PAYED()
 */
final class AdvertisementStatusEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'PENDING' => strtolower('PENDING'),
            'APPROVED' => strtolower('APPROVED'),
            'REJECTED' => strtolower('REJECT'),
            'EXPIRED' => strtolower('EXPIRED'),
            'PAYED' => strtolower('PAYED'),
        ];
    }

    /**
     * @inheritDoc
     */
    protected static function labels(): array
    {
        return [
            'PENDING' => 'در انتظار تایید',
            'APPROVED' => 'تایید شده',
            'REJECTED' => 'عدم تایید',
            'EXPIRED' => 'منقضی',
            'PAYED' => 'پرداخت شده',
        ];
    }
}
