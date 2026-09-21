<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;
/**
 * @method static self IOS()
 * @method static self ANDROID()
 */
final class MobilePlatformTypeEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'IOS' =>  strtolower('IOS'),
            'ANDROID' =>  strtolower('ANDROID'),
        ];
    }

    /**
     * @inheritDoc
     */
    protected static function labels(): array
    {
        return [
            'IOS' => 'iOS',
            'ANDROID' => 'Android',
        ];
    }
}
