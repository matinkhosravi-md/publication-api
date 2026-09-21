<?php

namespace App\Http\Requests\Webinar;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWebinarRequest extends FormRequest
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
            'id' => ['required', 'numeric', 'exists:webinars,id'],
            'title' => ['sometimes', 'string'],
            'url' => ['sometimes', 'string'],
            'description' => ['sometimes', 'string'],
            'start_at' => ['sometimes', 'timestamps'],
            'expired' => ['sometimes', 'boolean'],
            'file' => ['sometimes', 'file'],
        ];
    }
}
