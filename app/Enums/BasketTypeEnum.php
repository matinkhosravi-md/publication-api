<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;
/**
 * @method static self PACKAGE()
 * @method static self PRODUCT()
 */
final class BasketTypeEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'PRODUCT' => strtolower('PRODUCT'),
            'PACKAGE' =>  strtolower('PACKAGE'),
        ];
    }
}
