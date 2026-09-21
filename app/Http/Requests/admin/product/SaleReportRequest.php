<?php

namespace App\Http\Requests\admin\product;

use App\Enums\ProductTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class SaleReportRequest extends FormRequest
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
            'product_id'=>['sometimes','numeric','exists:products,id'],
            'type'=>['sometimes',new EnumRule(ProductTypeEnum::class)],
            'start_date'=>['sometimes'],
            'end_date'=>['sometimes'],
        ];
    }
}
