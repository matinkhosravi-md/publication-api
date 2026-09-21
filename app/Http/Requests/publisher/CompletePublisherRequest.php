<?php

namespace App\Http\Requests\publisher;

use App\Enums\PublisherTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class CompletePublisherRequest extends FormRequest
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
            'type' => ['required', new EnumRule(PublisherTypeEnum::class)],
            'international_id' => ["required_if:type," . PublisherTypeEnum::REALPERSONALITY()->value, 'string', 'max:10'],
            'registry_number' => ['required_if:type,' . PublisherTypeEnum::LEGALPERSONALITY()->value],
            'address' => ['required_if:type,' . PublisherTypeEnum::LEGALPERSONALITY()->value],
            'zip_code' => ['required_if:type,' . PublisherTypeEnum::LEGALPERSONALITY()->value,'max:11'],
            'file'=>['required'],
            'name'=>['required','string']
        ];
    }
}
