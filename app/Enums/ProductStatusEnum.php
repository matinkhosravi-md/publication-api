<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;

/**
 * @method static self ENABLE()
 * @method static self DISABLE()
 * @method static self NON()
 */
final class ProductStatusEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'ENABLE' =>  strtolower('ENABLE'),
            'DISABLE' =>  strtolower('DISABLE'),
            'NON' =>  strtolower('NON'),
        ];
    }
    /**
     * @inheritDoc
     */
    protected static function labels(): array
    {
        return [
            'ENABLE' => 'فعال',
            'DISABLE' => 'غیرفعال',
            'NON' => 'غیرقابل فروش',
        ];
    }
}
