<?php

namespace App\Http\Requests\admin\creator;

use Illuminate\Foundation\Http\FormRequest;

class ShowCreatorRequest extends FormRequest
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
            'id'=>'required|numeric|exists:creators,id'
        ];
    }
}
