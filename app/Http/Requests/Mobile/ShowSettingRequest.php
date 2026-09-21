<?php

namespace App\Http\Requests\Mobile;

use App\Enums\SettingTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class ShowSettingRequest extends FormRequest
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
            'type'=>['required',new EnumRule(SettingTypeEnum::class)],
            'setting_key'=>['required','string'],
        ];
    }
}
