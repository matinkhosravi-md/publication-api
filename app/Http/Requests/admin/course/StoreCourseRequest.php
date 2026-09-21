<?php

namespace App\Http\Requests\admin\course;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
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
            'product_id'=>['required','numeric','exists:products,id'],
            'title'=>['required','string','max:255'],
            'description'=>['sometimes','string'],
        ];
    }
}
