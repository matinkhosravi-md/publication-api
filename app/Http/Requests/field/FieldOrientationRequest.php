<?php

namespace App\Http\Requests\field;

use Illuminate\Foundation\Http\FormRequest;

class FieldOrientationRequest extends FormRequest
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
            'field_id'=>'required|numeric|exists:fields,id',
            'orientation_id'=>'required|array|exists:orientations,id'
        ];
    }
}
