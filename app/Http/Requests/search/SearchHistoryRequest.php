<?php

namespace App\Http\Requests\search;

use App\Enums\ProductTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SearchHistoryRequest extends FormRequest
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
            'key' => ['string','sometimes',],
            'type' => ['string',Rule::in(array_merge(ProductTypeEnum::toValues(), ['physical_book']))]
        ];
    }
}
