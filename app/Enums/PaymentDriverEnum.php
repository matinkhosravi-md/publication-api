<?php

namespace App\Enums;

use phpDocumentor\Reflection\Types\Static_;
use Spatie\Enum\Laravel\Enum;
/**
 * @method static self FAKE()
 * @method static self PARSIAN()
 */
final class PaymentDriverEnum extends Enum
{
    /**
     * @inheritDoc
     */
    protected static function values(): array
    {
        return [
//            'BEHPARDAKHT' => strtolower('BEHPARDAKHT'),
//            'SAMAN' => strtolower('SAMAN'),
//            'PASARGAD' => strtolower('PASARGAD'),
            'PARSIAN' => strtolower('PARSIAN'),
            'FAKE' => 'fake',
//            'DIGIPAY' => strtolower('DIGIPAY'),
        ];
    }

    /**
     * @inheritDoc
     */
    protected static function labels(): array
    {
        return [
//            'BEHPARDAKHT' => 'به پرداخت',
//            'SAMAN' => 'سامان',
//            'PASARGAD' => 'پاسارگاد',
            'PARSIAN' => 'پارسیان',
            'FAKE' => 'درگاه آزمایشی',
//            'DIGIPAY' => 'دیجی پی',
        ];
    }

    public static function icons($driver)
    {
       $data=[
//            'BEHPARDAKHT' => '/upload/files/gallery/2022-5-10/behpardakht.png',
//            'SAMAN' => '/upload/files/gallery/2022-5-10/saman.png',
//            'PASARGAD' => '/upload/files/gallery/2022-5-10/Pasargad.png',
            'FAKE' => '',
            'PARSIAN' => '/upload/files/gallery/2022-5-10/Parsian.png',
//            'DIGIPAY' => '/upload/files/gallery/2022-5-10/digipay.jpg',
           ];
       return $data[$driver];


    }

}
