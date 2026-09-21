<?php

namespace App\Http\Requests\scratch;

use Illuminate\Foundation\Http\FormRequest;

class checkAndActiveProduct extends FormRequest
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
            'code' => ['required', 'string', 'exists:scratch_products,code']
        ];
    }
}
