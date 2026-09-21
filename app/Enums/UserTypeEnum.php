<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;
/**
 * @method static self ADMIN()
 * @method static self PUBLISHER()
 * @method static self ACCOUNTANT()
 * @method static self SUPPORTER()
 * @method static self MARKETER()
 * @method static self PM()
 * @method static self USER()
 * @method static self CREATOR()
 */
final class UserTypeEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'ADMIN' =>  strtolower('ADMIN'),
            'PUBLISHER' => strtolower('PUBLISHER'),
            'ACCOUNTANT' =>  strtolower('ACCOUNTANT'),
            'SUPPORTER' => strtolower('SUPPORTER'),
            'MARKETER'=> strtolower('MARKETER'),
            'PM'=> strtolower('PM'),
            'USER'=> strtolower('USER'),
            'CREATOR'=> strtolower('CREATOR'),
        ];
    }
}
