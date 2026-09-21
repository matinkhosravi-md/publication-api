<?php

namespace App\Http\Requests\admin\Coworker;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCoworkerRequest extends FormRequest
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
            "id" => ['required', 'int'],
            "name" => ['sometimes', 'string'],
            "file" => ['sometimes'],
            'slug' => ['sometimes', 'unique:coworkers,slug']

        ];
    }
}
