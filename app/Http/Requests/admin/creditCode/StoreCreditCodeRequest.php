<?php

namespace App\Http\Requests\admin\creditCode;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreCreditCodeRequest extends FormRequest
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
            'code' => ['required','unique:credit_codes,code','string','min:3','max:10'],
            'user_id' => ['RequiredWithoutAll:product_id','array'],
            'product_id' => ['RequiredWithoutAll:user_id','array'],
            'discount_type' => ['required',Rule::in(['amount', 'percent'])],
            'discount_amount' => ['required_if:discount_type,amount','numeric'],
            'discount_percent' => ['required_if:discount_type,percent','numeric'],
            'expire_at' => ['required','int']
        ];
    }
}
