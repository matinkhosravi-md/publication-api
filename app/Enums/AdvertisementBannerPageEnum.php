<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;

/**
 * @method static self HOMESLIDER()
 * @method static self HOMEFOOTER()
 * @method static self FIELDCATEGORY()
 */
final class AdvertisementBannerPageEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'HOMESLIDER' => 'home_slider',
            'HOMEFOOTER' => 'home_footer',
            'FIELDCATEGORY' => 'field_category',
        ];
    }
}
