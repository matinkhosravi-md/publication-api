<?php

namespace App\Http\Requests\admin\address;

use Illuminate\Foundation\Http\FormRequest;

class StoreAddressRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'title'=>'sometimes|string|max:255',
            'address'=>'required|string',
            'user_id'=>'required|numeric|exists:users,id'
        ];
    }
}
