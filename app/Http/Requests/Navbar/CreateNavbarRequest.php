<?php

namespace App\Http\Requests\Navbar;

use Illuminate\Foundation\Http\FormRequest;

class CreateNavbarRequest extends FormRequest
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
            'title' => ['required', 'string'],
            'slug' => ['required', 'string'],
            'href' => ['required', 'string'],
            'priority' => ['required', 'integer'],
            'icon' => ['sometimes', 'string'],
            'parent_id' => ['sometimes', 'numeric', 'exists:navbars,id'],
        ];
    }
}
