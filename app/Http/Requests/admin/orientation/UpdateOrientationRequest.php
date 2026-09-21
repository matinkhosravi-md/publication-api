<?php

namespace App\Http\Requests\admin\orientation;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrientationRequest extends FormRequest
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
            'orientation_id'=>['required','numeric','exists:orientations,id']
        ];
    }
}
