<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;
/**
 * @method static self COMPLETED()
 * @method static self PROGRESS()
 * @method static self CANCELED()
 */
final class OrderStatusEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'COMPLETED' => strtolower('COMPLETED'),
            'PROGRESS' => strtolower('PROGRESS'),
            'CANCELED' => strtolower('CANCELED'),
        ];
    }

    /**
     * @inheritDoc
     */
    protected static function labels(): array
    {
        return [
            'COMPLETED' => 'تکمیل شده',
            'PROGRESS' => 'در حال انجام',
            'CANCELED' => 'معلق شده',
        ];
    }
}
