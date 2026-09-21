<?php

namespace App\Http\Requests\admin\package;

use App\Enums\ProductDiscountType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\RequiredIf;
use Spatie\Enum\Laravel\Rules\EnumRule;

class UpdatePackageRequest extends FormRequest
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
            'title' => ['sometimes', 'string'],
            'description' => ['sometimes', 'string'],
            'tags' => ['sometimes', 'array', 'exists:tags,id'],
            'products' => ['sometimes', 'array', 'exists:products,id'],
            'price' => ['sometimes'],
            'discount_type' => ['sometimes', new EnumRule(ProductDiscountType::class)],
            'discount' => [new RequiredIf($this->has('discount_type'))],
            'package_id'=>['required','numeric','exists:packages,id']
        ];
    }
}
