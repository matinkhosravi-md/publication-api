<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;
/**
 * @method static self LINK()
 * @method static self ENTITY()
 */
final class TypeBannerEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'LINK' =>  strtolower('LINK'),
            'ENTITY' =>  strtolower('ENTITY'),
        ];
    }
}
