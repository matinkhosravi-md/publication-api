<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;
/**
 * @method static self ACTIVE()
 * @method static self DISABLE()
 */
final class StatusBannerEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'ACTIVE' =>  strtolower('ACTIVE'),
            'DISABLE' =>  strtolower('DISABLE'),
        ];
    }
}
