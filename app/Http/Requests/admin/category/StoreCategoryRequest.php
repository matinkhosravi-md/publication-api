<?php

namespace App\Http\Requests\admin\category;

use Illuminate\Foundation\Http\FormRequest;
use phpDocumentor\Reflection\TypeResolver;

class StoreCategoryRequest extends FormRequest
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
            'name'=>['required','string'],
            'slug'=>['required','string']
        ];
    }
}
