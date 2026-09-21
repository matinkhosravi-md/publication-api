<?php

namespace App\Http\Requests\publisher;

use Illuminate\Foundation\Http\FormRequest;

class IndexPublisherRequest extends FormRequest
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
            'perPage'=>['sometimes','numeric'],
            'page'=>['sometimes','numeric']
        ];
    }
}
