<?php

namespace App\Http\Requests\admin\address;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAddressRequest extends FormRequest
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
            'title'=>'nullable|string|max:255',
            'address'=>'nullable|string',
            'address_id'=>'required|numeric|exists:addresses,id'
        ];
    }

}
