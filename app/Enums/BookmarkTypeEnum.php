<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;
/**
 * @method static self VIDEO()
 * @method static self BOOK()
 * @method static self SOUND()
 * @method static self Article()
 * @method static self Package()

 */
final class BookmarkTypeEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'VIDEO' =>  strtolower('VIDEO'),
            'BOOK' =>  strtolower('BOOK'),
            'SOUND' =>  strtolower('SOUND'),
            'Article'=>  strtolower('Article'),
            'Package'=>  strtolower('Package'),
        ];
    }
}
