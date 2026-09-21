<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;
/**
 * @method static self BANNER()
 * @method static self VIDEO()
 */
final class AdvertisementTypeEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'BANNER' => strtolower('BANNER'),
            'VIDEO' => strtolower('VIDEO'),
        ];
    }
}
