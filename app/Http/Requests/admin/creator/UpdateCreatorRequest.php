<?php

namespace App\Http\Requests\admin\creator;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCreatorRequest extends FormRequest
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
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('extra_fields'))) {
            $decoded = json_decode($this->input('extra_fields'), true);
            if (json_last_error() === JSON_ERROR_NONE) $this->merge(['extra_fields' => $decoded]);
        }
    }

    public function rules()
    {
        return [
            'image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'academic_rank' => ['sometimes', 'nullable', 'string', 'max:255'],
            'field_of_study' => ['sometimes', 'nullable', 'string', 'max:255'],
            'teaching_university' => ['sometimes', 'nullable', 'string', 'max:255'],
            'extra_fields' => ['sometimes', 'nullable', 'array'],
            'name'=>['required','string','max:255'],
            'meta_name'=>['sometimes','string','max:255'],
            'creator_id'=>['required','numeric','exists:creators,id']

        ];
    }
}
