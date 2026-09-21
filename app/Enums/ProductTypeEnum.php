<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;


/**
 * @method static self VIDEO()
 * @method static self BOOK()
 * @method static self Sound()
 * @method static self Article()
 * @method static self ALL()
 */
final class ProductTypeEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'VIDEO' =>  strtolower('VIDEO'),
            'BOOK' =>  strtolower('BOOK'),
            'Sound' =>  strtolower('Sound'),
            'Article'=> strtolower('Article'),
            'ALL' =>  strtolower('ALL'),
        ];
    }
    /**
     * @inheritDoc
     */
    protected static function labels(): array
    {
        return [
            'VIDEO' => 'ویدئو',
            'BOOK' => 'کتاب',
            'Sound' => 'پادکست',
            'Article'=>'مقاله',
            'ALL' => 'ترکیب'
        ];
    }
}
