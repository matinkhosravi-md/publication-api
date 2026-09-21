<?php

namespace App\Http\Requests\admin\Scratch;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\RequiredIf;

class StoreScratchRequest extends FormRequest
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
            'product_id' => [new RequiredIf(!$this->has('package_id')), 'numeric', 'exists:products,id'],
            'package_id' => [new RequiredIf(!$this->has('product_id')), 'numeric', 'exists:packages,id'],
            'quantity' => ['required', 'numeric'],
        ];
    }
}
