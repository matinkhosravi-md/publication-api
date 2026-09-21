<?php

namespace App\Http\Requests\publisher\Advertisement;

use App\Enums\AdvertisementBannerPageEnum;
use App\Enums\AdvertisementTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\RequiredIf;
use Spatie\Enum\Laravel\Rules\EnumRule;

class StoreAdvertisementRequest extends FormRequest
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
            'start_date' => ['required'],
            'end_date' => ['required'],
            'type' => ['required', new EnumRule(AdvertisementTypeEnum::class)],
            'page' => [new RequiredIf($this->input('type') == AdvertisementTypeEnum::BANNER()->value),
                new EnumRule(AdvertisementBannerPageEnum::class)],
            'field_id' => [
                new RequiredIf($this->input('type') == AdvertisementTypeEnum::BANNER()->value &&
                    $this->input('page') == AdvertisementBannerPageEnum::FIELDCATEGORY()->value),
                'exists:fields,id'
            ],
            'priority' => [
                new RequiredIf($this->input('type') == AdvertisementTypeEnum::BANNER()->value &&
                    $this->input('page') == AdvertisementBannerPageEnum::HOMESLIDER()->value),
                Rule::in([1, 2, 3, 4]),
            ],

            'file' => [
                'required'
            ],
            'product_ids' => [new RequiredIf($this->input('type') == AdvertisementTypeEnum::VIDEO()->value), 'array', 'exists:products,id']
        ];
    }
}
