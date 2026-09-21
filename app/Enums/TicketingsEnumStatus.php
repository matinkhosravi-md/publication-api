<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;

/**
 * @method static self PROGRESS()
 * @method static self CLOSED()
 * @method static self ANSWERED()
 */
final class TicketingsEnumStatus extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'PROGRESS' =>  strtolower('PROGRESS'),
            'CLOSED'=> strtolower('CLOSED'),
            'ANSWERED'=> strtolower('ANSWERED'),
        ];
    }

    protected static function labels()
    {
        return [
            'PROGRESS' => 'در حال بررسی',
            'CLOSED'=>'بسته شده',
            'ANSWERED'=>'پاسخ داده شده',
        ];
    }
}
