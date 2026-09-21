<?php

namespace App\Http\Requests\admin\field;

use Illuminate\Foundation\Http\FormRequest;
use phpDocumentor\Reflection\TypeResolver;

class StoreFieldRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'meta_name' => ['nullable', 'string', 'max:255'],
            'file' => ['nullable', 'image']
        ];
    }

}
