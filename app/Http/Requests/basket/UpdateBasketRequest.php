<?php

namespace App\Http\Requests\basket;

use App\Enums\BasketStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class UpdateBasketRequest extends FormRequest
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
            'quantity'=>['sometimes','integer','min:1','max:127'],
            'id'=>['required','numeric','exists:baskets,id'],
            'status'=>['sometimes',new EnumRule(BasketStatusEnum::class)]
        ];
    }
}
