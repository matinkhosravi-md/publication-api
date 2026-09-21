<?php

namespace App\Http\Requests\admin\Scratch;

use Illuminate\Foundation\Http\FormRequest;

class UpdateScratchRequest extends FormRequest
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
            'scratch_id' => ['required', 'numeric', 'exists:scratch_products,id'],
            'code' => ['sometimes', 'string', 'unique:scratch_products,code'],
            'windows_player' => ['sometimes', 'boolean'],
        ];
    }
}
