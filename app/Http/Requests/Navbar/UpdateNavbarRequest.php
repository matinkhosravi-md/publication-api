<?php

namespace App\Http\Requests\Navbar;


use Illuminate\Foundation\Http\FormRequest;

class UpdateNavbarRequest extends FormRequest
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
            'id' => ['required', 'int'],
            'priority' => ['sometimes', 'int'],
            'title' => ['sometimes', 'string'],
            'slug' => ['sometimes', 'string'],
            'href' => ['sometimes', 'string'],
            'icon' => ['sometimes', 'string'],
            'parent_id' => ['sometimes', 'numeric', 'exists:navbars,id'],
        ];
    }
}
