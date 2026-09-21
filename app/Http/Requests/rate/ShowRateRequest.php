<?php

namespace App\Http\Requests\rate;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\RequiredIf;

class ShowRateRequest extends FormRequest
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
            'product_id'=>['numeric','exists:products,id',new RequiredIf(!$this->has('package_id'))],
            'package_id'=>['numeric','exists:packages,id',new RequiredIf(!$this->has('product_id'))],
        ];
    }
}
