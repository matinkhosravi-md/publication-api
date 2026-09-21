<?php

namespace App\Http\Requests\admin\SalesRepresentative;

use Illuminate\Foundation\Http\FormRequest;

class CreateSalesRepresentativeRequest extends FormRequest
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
            'name' => ['required', 'string'],
            'slug' => ['sometimes', 'string'],
            'phone' => ['required', 'string'],
            'file' => ['sometimes'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string'],
            'state' => ['required', 'string'],
        ];
    }
}
