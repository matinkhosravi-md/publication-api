<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class VerifyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'otp' => ['required', 'numeric'],
            'device_id'=>['required'],
            'platform'=>['required'],
            'app_ver'=>['sometimes'],
            'device_factory'=>['sometimes'],
            'device_model'=>['sometimes'],
            'device_product'=>['sometimes'],
            'os_ver'=>['sometimes'],
            'android_ver'=>['sometimes'],
            'store'=>['sometimes'],
//            'mac_address'=>['required'],
            'width'=>['sometimes','numeric'],
            'height'=>['sometimes','numeric'],
            'dpi'=>['sometimes','numeric'],
            'fcm_token'=>['sometimes'],
        ];

    }

}
