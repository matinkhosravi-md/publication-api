<?php

namespace App\Http\Requests\publisher;

use Illuminate\Foundation\Http\FormRequest;

class ShowPublisherRequest extends FormRequest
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
            'id'=>'required|numeric|exists:publishers,id',
            'field_id'=>['sometimes','numeric','exists:fields,id']
        ];
    }
}
