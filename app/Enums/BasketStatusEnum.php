<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;
/**
 * @method static self PENDING()
 * @method static self EXPIRED()
 * @method static self ORDERED()
 * @method static self DELETED()
 */
final class BasketStatusEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'PENDING' => strtolower('PENDING'),
            'EXPIRED' => strtolower('EXPIRED'),
            'ORDERED' => strtolower('ORDERED'),
            'DELETED' => strtolower('DELETED'),
        ];
    }
}
