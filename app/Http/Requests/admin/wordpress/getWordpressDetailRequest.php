<?php

namespace App\Http\Requests\admin\wordpress;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class getWordpressDetailRequest extends FormRequest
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
            'wordpress_id' => ['required', 'array'],
            'phone' => ['required', 'max:11'],
            'type' => ['required', Rule::in(['lms', 'shop'])]
        ];
    }
}
