<?php

namespace App\Http\Requests\admin\field;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFieldRequest extends FormRequest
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
            'name' => ['sometimes', 'string', 'max:255'],
            'meta_name' => ['sometimes', 'string', 'max:255'],
            'field_id'=>['required','numeric','exists:fields,id']
        ];
    }


}
