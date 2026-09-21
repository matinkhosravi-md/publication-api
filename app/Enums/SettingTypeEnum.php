<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;
/**
 * @method static self SITE()
 * @method static self APP()
 */
final class SettingTypeEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'SITE' =>  strtolower('SITE'),
            'APP' =>  strtolower('APP'),
        ];
    }
}
