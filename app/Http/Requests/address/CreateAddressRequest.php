<?php

namespace App\Http\Requests\address;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateAddressRequest extends FormRequest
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
            'title' => 'string|max:255',
            'address' => 'required|string',
//            'zip_code' => ['required', 'max:10', Rule::unique('addresses', 'zip_code')->where(function ($query) {
//                return $query->where('user_id', $this->user()->id);
//            })]
        ];
    }

}
