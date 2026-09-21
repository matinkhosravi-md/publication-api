<?php

namespace App\Http\Requests\basket;

use App\Enums\BasketTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\RequiredIf;
use Spatie\Enum\Laravel\Rules\EnumRule;

class StoreBasketRequest extends FormRequest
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
            'product_id'=>[new  RequiredIf(!$this->has('subscription_id')&& !$this->has('package_id')),'numeric','exists:products,id'],
            'quantity'=>['integer','required','min:1','max:127'],
            'package_id'=>[new  RequiredIf(!$this->has('subscription_id')&& !$this->has('product_id')),'numeric','exists:packages,id'],
            'type'=>['required',new EnumRule(BasketTypeEnum::class)],
            'is_used_windows_player'=>['sometimes'],
        ];
    }
}
