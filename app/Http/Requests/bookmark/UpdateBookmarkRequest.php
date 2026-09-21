<?php

namespace App\Http\Requests\bookmark;

use App\Enums\BookmarkTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class UpdateBookmarkRequest extends FormRequest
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
            'product_id'=>['required_unless:type,package','numeric','exists:products,id'],
            'package_id'=>['required_if:type,package','numeric','exists:packages,id'],
            'type'=>['required',new EnumRule(BookmarkTypeEnum::class)],
            'id'=>['required','numeric','exists:bookmarks,id']
        ];
    }
}
