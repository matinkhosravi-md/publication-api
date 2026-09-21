<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;

/**
 * @method static self REALPERSONALITY()
 * @method static self LEGALPERSONALITY()
 */
final class PublisherTypeEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'REALPERSONALITY' => 'real_personality',
            'LEGALPERSONALITY' => 'legal_personality',
        ];
    }

    /**
     * @inheritDoc
     */
    protected static function labels(): array
    {
        return [
            'REALPERSONALITY' => 'حقیقی',
            'LEGALPERSONALITY' => 'حقوقی',
        ];
    }
}
