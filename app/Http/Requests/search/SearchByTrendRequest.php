<?php

namespace App\Http\Requests\search;

use App\Enums\ProductTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use phpDocumentor\Reflection\TypeResolver;
use Illuminate\Validation\Rule;

class SearchByTrendRequest extends FormRequest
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
            'id'=>['required','numeric','exists:tags,id'],
            'type'=>['sometimes',Rule::in(array_merge(ProductTypeEnum::toValues(), ['physical_book']))],
        ];
    }
}
