<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;

/**
 * @method static self HIGH()
 * @method static self NORMAL()
 * @method static self LOW()
 */
final class PushNotificationPriorityEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'HIGH' => strtolower('HIGH'),
            'NORMAL' => strtolower('NORMAL'),
            'LOW' => strtolower('LOW'),
        ];
    }

    /**
     * @inheritDoc
     */
    protected static function labels(): array
    {
        return [
            'HIGH' =>'بالا',
            'NORMAL' =>'متوسط',
            'LOW' => 'ضعیف',
        ];
    }
}
