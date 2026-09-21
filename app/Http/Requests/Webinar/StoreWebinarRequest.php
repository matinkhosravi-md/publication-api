<?php

namespace App\Http\Requests\Webinar;

use Illuminate\Foundation\Http\FormRequest;

class StoreWebinarRequest extends FormRequest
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
            'url' => ['required', 'string'],
            'description' => ['sometimes', 'string'],
            'start_at' => ['sometimes'],
            'file' => ['sometimes', 'file'],
        ];
    }
}
