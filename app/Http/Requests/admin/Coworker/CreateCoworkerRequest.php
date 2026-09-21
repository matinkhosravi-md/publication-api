<?php

namespace App\Http\Requests\admin\Coworker;

use Illuminate\Foundation\Http\FormRequest;

class CreateCoworkerRequest extends FormRequest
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
            "name" => ['required', 'string'],
            "file" => ['required'],
            'slug' => ['sometimes', 'unique:coworkers,slug']
        ];
    }
}
