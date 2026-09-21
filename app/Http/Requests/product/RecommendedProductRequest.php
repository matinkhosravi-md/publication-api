<?php

namespace App\Http\Requests\product;

use Illuminate\Foundation\Http\FormRequest;

class RecommendedProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'id' => ['required', 'numeric', 'exists:products,id'],
        ];
    }
}
