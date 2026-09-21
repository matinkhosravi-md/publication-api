<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;
/**
 * @method static self Amount()
 * @method static self Percent()
 */
final class ProductDiscountType extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'Amount' =>  strtolower('Amount'),
            'Percent' =>  strtolower('Percent'),
        ];
    }
    /**
     * @inheritDoc
     */
    protected static function labels(): array
    {
        return [
            'Amount' => 'مبلغ',
            'Percent' => 'درصد',
        ];
    }
}
