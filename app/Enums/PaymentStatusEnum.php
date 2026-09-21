<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;
/**
 * @method static self PENDING()
 * @method static self PAYED()
 * @method static self CANCELED()
 */
final class PaymentStatusEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'PENDING' =>  strtolower('PENDING'),
            'PAYED' =>  strtolower('PAYED'),
            'CANCELED' =>  strtolower('CANCELED'),
        ];
    }

    /**
     * @inheritDoc
     */
    protected static function labels(): array
    {
        return [
            'PENDING' => 'در انتظار',
            'PAYED' => 'پرداخت شده',
            'CANCELED' => 'انصراف',
        ];
    }
}
