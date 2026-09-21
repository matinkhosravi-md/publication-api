<?php

namespace App\Http\Requests\admin\Mobile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMobileRequest extends FormRequest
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
            'setting_key'=>['required','string','max:255'],
            'setting_value'=>['required','array'],
            'setting_id'=>['required','numeric','exists:settings,id']
        ];
    }
}
