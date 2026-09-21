<?php

namespace App\Http\Requests\admin\Mobile;

use App\Enums\SettingTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use phpDocumentor\Reflection\TypeResolver;
use Spatie\Enum\Laravel\Rules\EnumRule;

class StoreMobileRequest extends FormRequest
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
            'setting_key'=>'required|string|max:255',
            'setting_value'=>'required|array',
            'type'=>['required', new EnumRule(SettingTypeEnum::class)]
        ];
    }
}
