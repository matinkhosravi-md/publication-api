<?php

namespace App\Http\Requests\admin\tax;

use App\Enums\StatusTaxEnum;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class UpdateTaxRequest extends FormRequest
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
            'title'=>['required','string','max:255'],
            'description'=>['sometimes','string'],
            'price'=>['required'],
            'file'=>['sometimes','image'],
            'status'=>['sometimes',new EnumRule(StatusTaxEnum::class)],
            'tax_id'=>['required','numeric','exists:taxes,id']
        ];
    }
}
