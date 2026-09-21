<?php

namespace App\Http\Requests\Payment;

use App\Enums\PaymentDriverEnum;
use Illuminate\Foundation\Http\FormRequest;
use phpDocumentor\Reflection\Types\True_;
use Spatie\Enum\Laravel\Rules\EnumRule;

class PayRequest extends FormRequest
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
            'order_id'=>['required','numeric','exists:orders,id'],
            'driver'=>['required',new EnumRule(PaymentDriverEnum::class)]
        ];
    }
}
