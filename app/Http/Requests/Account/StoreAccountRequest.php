<?php

namespace App\Http\Requests\Account;

use Illuminate\Foundation\Http\FormRequest;

class StoreAccountRequest extends FormRequest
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
            "card_number"=>['required','min:16','max:16'],
            "sheba"=>['required','min:24','max:24'],
            "bank_id"=>['required','numeric','exists:banks,id']
        ];
    }
}
