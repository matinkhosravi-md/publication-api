<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;
/**
 * @method static self MALE()
 * @method static self FEMALE()
 */
final class GenderTypeEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'MALE' => strtolower('MALE'),
            'FEMALE' =>  strtolower('FEMALE'),
        ];
    }

    /**
     * @inheritDoc
     */
    protected static function labels(): array
    {
        return [
            'MALE' => 'male',
            'FEMALE' => 'female',
        ];
    }
}
