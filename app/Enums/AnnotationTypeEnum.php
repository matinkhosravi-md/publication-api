<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;
/**
 * @method static self NOTE()
 * @method static self HIGHLIGHT()
 */
final class AnnotationTypeEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
            'NOTE' => strtolower('NOTE'),
            'HIGHLIGHT' => strtolower('HIGHLIGHT'),
        ];
    }
}
