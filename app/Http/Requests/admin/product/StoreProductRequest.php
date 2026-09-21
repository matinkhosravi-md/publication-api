<?php

namespace App\Http\Requests\admin\product;

use App\Enums\ProductDiscountType;
use App\Enums\ProductStatusEnum;
use App\Enums\ProductTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\RequiredIf;
use Spatie\Enum\Laravel\Rules\EnumRule;

class StoreProductRequest extends FormRequest
{
    use \App\Rules\BookProductInput;

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

protected function prepareForValidation(): void
{
    if (is_array($this->input('creators'))) {
        $this->merge(['creators' => array_map(function ($creator) {
            return is_scalar($creator) ? ['creator_id' => $creator, 'role' => ''] : $creator;
        }, $this->input('creators'))]);
    }
    foreach (['price', 'printing_number'] as $field) {
        if ($this->has($field)) $this->merge([$field => $this->convertPersianNumbers($this->input($field))]);
    }
}

private function convertPersianNumbers($value)
{
    if ($value === null) {
        return null;
    }

    return strtr((string) $value, [
        '۰' => '0',
        '۱' => '1',
        '۲' => '2',
        '۳' => '3',
        '۴' => '4',
        '۵' => '5',
        '۶' => '6',
        '۷' => '7',
        '۸' => '8',
        '۹' => '9',
        '٠' => '0',
        '١' => '1',
        '٢' => '2',
        '٣' => '3',
        '٤' => '4',
        '٥' => '5',
        '٦' => '6',
        '٧' => '7',
        '٨' => '8',
        '٩' => '9',
    ]);
}


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
{
    return [
        'book_format' => ['sometimes', 'nullable', 'in:electronic,physical'],
        'parent_id' => ['sometimes', 'nullable', 'integer', 'exists:products,id'],
        'title' => ['required', 'string'],
        'description' => ['required', 'string'],
        'type' => ['required', new EnumRule(ProductTypeEnum::class)],
        'status' => ['required', new EnumRule(ProductStatusEnum::class)],
        'publisher_id' => ['required', 'numeric', 'exists:publishers,id'],

        'creators' => ['required', 'array', 'min:1'],
        'creators.*.creator_id' => ['required', 'numeric', 'exists:creators,id'],
        'creators.*.role' => ['present', 'nullable', 'string', 'in:author,writer,translator,teacher,cameraman,speaker,narrator,compiled_by'],

        'tags' => ['required', 'array'],
        'tags.*' => ['required', 'numeric', 'exists:tags,id'],

        'categories' => ['required', 'array', 'min:1'],
        'categories.*' => ['required', 'numeric', 'exists:categories,id'],

        'price' => ['required','integer','min:0'],
        'discount_type' => ['sometimes', new EnumRule(ProductDiscountType::class)],
        'discount' => [new RequiredIf($this->has('discount_type'))],
        'isbn' => [new RequiredIf($this->input('type') == 'book')],
        'isbn13' => [new RequiredIf($this->input('type') == 'book')],
        'printing_number' => [new RequiredIf($this->input('type') == 'book')]
    ];
}

}
