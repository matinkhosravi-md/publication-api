<?php

namespace App\Http\Requests\product;

use Illuminate\Foundation\Http\FormRequest;

class ShowProductRequest extends FormRequest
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
        if (!$this->filled('id') && $this->filled('productId')) {
            $this->merge(['id' => $this->input('productId')]);
        }
    }

    public function rules()
    {
        return [
            'id'=>['required','numeric','exists:products,id']
        ];
    }
}
