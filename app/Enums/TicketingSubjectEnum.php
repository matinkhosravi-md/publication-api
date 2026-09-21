<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;
/**
 * @method static self PRODUCT()
 * @method static self FINANCIAL()
 * @method static self PERFORMANCE()
 * @method static self PACKAGE()
 * @method static self ORDER()
 * @method static self TRACKING_POST()
 */
final class TicketingSubjectEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'PRODUCT' => strtolower('PRODUCT'),
            'FINANCIAL'=> strtolower('FINANCIAL'),
            'PERFORMANCE' =>  strtolower('PERFORMANCE'),
            'PACKAGE'=> strtolower('PACKAGE'),
            'ORDER'=> strtolower('ORDER'),
            'TRACKING_POST'=> strtolower('TRACKING_POST'),
        ];
    }
    /**
     * @inheritDoc
     */
    protected static function labels(): array
    {
        return [
            'PRODUCT' => 'محصول',
            'FINANCIAL'=>'مالی',
            'PERFORMANCE' => 'کارایی',
            'PACKAGE'=>'پکیج',
            'ORDER'=>'سفارش',
            'TRACKING_POST'=>'پیگیری پستی کتاب فیزیکی',
        ];
    }
}
