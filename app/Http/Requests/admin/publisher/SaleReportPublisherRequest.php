<?php

namespace App\Http\Requests\admin\publisher;

use App\Enums\ProductTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class SaleReportPublisherRequest extends FormRequest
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
            'publisher_id'=>['required','numeric','exists:publishers,id'],
            'type'=>['sometimes',new EnumRule(ProductTypeEnum::class)],
            'start_date'=>['sometimes'],
            'end_date'=>['sometimes'],
        ];
    }
}
