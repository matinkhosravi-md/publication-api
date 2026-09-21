<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;

/**
 * @method static self ENABLE()
 * @method static self DISABLE()
 */
final class StatusTaxEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'ENABLE' => strtolower('ENABLE'),
            'DISABLE'=> strtolower('DISABLE'),
        ];
    }
}
