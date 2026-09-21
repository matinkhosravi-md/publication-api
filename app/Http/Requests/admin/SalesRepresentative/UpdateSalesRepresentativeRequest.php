<?php

namespace App\Http\Requests\admin\SalesRepresentative;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSalesRepresentativeRequest extends FormRequest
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
            'id' => ['required', 'int'],
            'name' => ['sometimes', 'string'],
            'slug' => ['sometimes', 'string'],
            'phone' => ['sometimes', 'string'],
            'file' => ['sometimes'],
            'address' => ['sometimes', 'string'],
            'city' => ['sometimes', 'string'],
            'state' => ['sometimes', 'string'],
        ];
    }
}
