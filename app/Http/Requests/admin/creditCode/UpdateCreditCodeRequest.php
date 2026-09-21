<?php

namespace App\Http\Requests\admin\creditCode;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCreditCodeRequest extends FormRequest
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
            'credit_code_id' => ['required','numeric','exists:credit_codes,id'],
            'discount_amount' => ['required_if:discount_type,amount','numeric'],
            'discount_percent' => ['required_if:discount_type,percent','numeric'],
            'expire_at' => ['int'],
            'expire' => [Rule::in([0,1])]
        ];
    }
}
