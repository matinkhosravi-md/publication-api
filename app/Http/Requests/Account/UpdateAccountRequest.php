<?php

namespace App\Http\Requests\Account;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAccountRequest extends FormRequest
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
            "account_id"=>['required','numeric','exists:bank_accounts,id'],
            "card_number"=>['sometimes','min:16','max:16','integer'],
            "sheba"=>['sometimes','min:24','max:24'],
            "bank_id"=>['sometimes','numeric','exists:banks,id']
        ];
    }
}
