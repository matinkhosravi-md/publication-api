<?php

namespace App\Http\Requests\admin\Advertisement;

use App\Enums\AdvertisementStatusEnum;
use App\Enums\AdvertisementTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class AdvertisementIndexRequest extends FormRequest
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
            'status' => ['sometimes', new EnumRule(AdvertisementStatusEnum::class)],
            'type' => ['sometimes', new EnumRule(AdvertisementTypeEnum::class)]
        ];
    }
}
